<div class="leftbar-tab-menu">
    <div class="main-icon-menu">
        <a href="{{ route('index') }}" class="logo logo-metrica d-block text-center">
            <span>
                <img src="{{ URL::asset('assets/images/logo-sm.png') }}" alt="logo-small" class="logo-sm">
            </span>
        </a>
        <div class="main-icon-menu-body">
            <div class="position-reletive h-100" data-simplebar style="overflow-x: hidden;">
                <ul class="nav nav-tabs" role="tablist" id="tab-menu">
                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard"
                        data-bs-trigger="hover">
                        <a href="#Dashboard" id="dashboard-tab" class="nav-link">
                            <i class="ti ti-smart-home menu-icon"></i>
                        </a>
                    </li>
                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Media"
                        data-bs-trigger="hover">
                        <a href="#media" id="media-tab" class="nav-link">
                            <i class="ti ti-player-play menu-icon"></i>

                        </a>
                    </li>
                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Subcriptions"
                        data-bs-trigger="hover">
                        <a href="#subcriptions" id="subcriptions-tab" class="nav-link">
                            <i class="ti ti-bell menu-icon"></i>
                        </a><!--end nav-link-->
                    </li><!--end nav-item-->

                    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Users"
                        data-bs-trigger="hover">
                        <a href="#Users" id="users-tab" class="nav-link">
                            <i class="ti ti-users menu-icon"></i>
                        </a><!--end nav-link-->
                    </li><!--end nav-item-->
                     @can('settings.view')
                     <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="right" title="Settings"
                        data-bs-trigger="hover">
                        <a href="#Settings" id="settings-tab" class="nav-link">
                            <i class="ti ti-settings menu-icon"></i>
                        </a><!--end nav-link-->
                    </li>
                     @endcan
              <!--end nav-item-->
                </ul><!--end nav-->
            </div><!--end /div-->
        </div><!--end main-icon-menu-body-->
        <div class="pro-metrica-end">
            <a href="" class="profile">
                <img src="{{ URL::asset('assets/images/users/user-4.jpg') }}" alt="profile-user"
                    class="rounded-circle thumb-sm">
            </a>
        </div><!--end pro-metrica-end-->
    </div>
    <!--end main-icon-menu-->

    <div class="main-menu-inner">
        <!-- LOGO -->
        <div class="topbar-left">
            <a href="{{ route('index') }}" class="logo">
                <span>
                    <img src="{{ URL::asset('assets/images/Ottmindlogo.svg') }}" alt="logo-large"
                        class="logo-lg logo-dark" style="height: 80px; width: 150px;">
                    <img src="{{ URL::asset('assets/images/logo.png') }}" alt="logo-large" class="logo-lg logo-light">
                </span>
            </a><!--end logo-->
        </div><!--end topbar-left-->
        <!--end logo-->
        <div class="menu-body navbar-vertical tab-content" data-simplebar>
            <div id="Dashboard" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="dasboard-tab">

                <div class="title-box">
                    <h6 class="menu-title">
                        <i class="ti ti-smart-home menu-icon"></i>
                        Dashboard Management
                    </h6>
                </div>

                <ul class="nav flex-column">

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-home me-2 menu-icon"></i>
                            Dashboard
                        </a>
                    </li>

                    <!-- Media Library -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-photo me-2 menu-icon"></i>
                            Media Library
                        </a>
                    </li>

                </ul>
            </div>

            <div id="media" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="media-tab">

                <div class="title-box">
                    <h6 class="menu-title">
                        <i class="ti ti-device-tv menu-icon me-2"></i>
                        Media Management
                    </h6>
                </div>


                <div class="navbar-collapse">

                    <ul class="navbar-nav">

                        <!-- Genres -->
                        <li class="nav-item">
                            <a href="#" class="nav-link d-flex align-items-center px-3 py-2 rounded">
                                <i class="ti ti-mask me-2"></i>
                                Genres
                            </a>
                        </li>

                        <!-- Movies -->
                        <li class="nav-item">
                            <a href="#" class="nav-link d-flex align-items-center px-3 py-2 rounded">
                                <i class="ti ti-movie me-2"></i>
                                Movies
                            </a>
                        </li>

                        <!-- TV Shows -->
                        <li class="nav-item">
                            <a href="#" class="nav-link d-flex align-items-center px-3 py-2 rounded">
                                <i class="ti ti-device-tv me-2"></i>
                                TV Shows
                            </a>
                        </li>

                        <!-- Cast & Crew -->
                        <li class="nav-item">
                            <a href="#" class="nav-link d-flex align-items-center px-3 py-2 rounded">
                                <i class="ti ti-users me-2"></i>
                                Cast & Crew
                            </a>
                        </li>

                        <!-- Ads Manager -->
                        <li class="nav-item">
                            <a href="#" class="nav-link d-flex align-items-center px-3 py-2 rounded">
                                <i class="ti ti-speakerphone me-2"></i>
                                Ads Manager
                            </a>
                        </li>

                    </ul>

                </div>
            </div>
            <!-- end Crypto -->
            <div id="subcriptions" class="main-icon-menu-pane tab-pane" role="tabpanel"
                aria-labelledby="subcriptions-tab">

                <div class="title-box">
                    <h6 class="menu-title">
                        <i class="ti ti-credit-card me-2 menu-icon"></i>
                        Subscriptions
                    </h6>
                </div>

                <div class="collapse navbar-collapse" id="sidebarCollapse_2">
                    <ul class="navbar-nav">

                        <!-- Subscriptions -->
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" href="#">
                                <i class="ti ti-users me-2 menu-icon"></i>
                                Subscriptions
                            </a>
                        </li>

                        <!-- Plans -->
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" href="#">
                                <i class="ti ti-package me-2 menu-icon"></i>
                                Plans
                            </a>
                        </li>

                        <!-- Plan Limits -->
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" href="#">
                                <i class="ti ti-adjustments me-2 menu-icon"></i>
                                Plan Limits
                            </a>
                        </li>

                        <!-- Rents History -->
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" href="#">
                                <i class="ti ti-history me-2 menu-icon"></i>
                                Rents History
                            </a>
                        </li>

                        <!-- Coupon -->
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" href="#">
                                <i class="ti ti-ticket me-2 menu-icon"></i>
                                Coupon
                            </a>
                        </li>

                    </ul>
                </div>
            </div>


            <div id="Users" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="users-tab">

                <div class="title-box">
                    <h6 class="menu-title">
                        <i class="ti ti-users me-2 menu-icon"></i>
                        Users Management
                    </h6>
                </div>

                <ul class="nav flex-column">

                    <!-- Users -->
                    @can('users.view')
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center"
                            href="{{ route('admin.users.index') }}">
                                <i class="ti ti-users me-2 menu-icon"></i>
                                Users
                            </a>
                        </li>
                    @endcan

                    <!-- Soon-To-Expire -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-clock me-2 menu-icon"></i>
                            Soon-To-Expire
                        </a>
                    </li>

                    <!-- Reviews -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-star me-2 menu-icon"></i>
                            Reviews
                        </a>
                    </li>

                    <!-- Roles & Permissions -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center justify-content-between" href="#sidebarRoles"
                            data-bs-toggle="collapse" role="button" aria-expanded="false"
                            aria-controls="sidebarRoles">

                            <span class="d-flex align-items-center">
                                <i class="ti ti-shield-lock me-2 menu-icon"></i>
                                Roles & Permissions
                            </span>

                            <i class="ti ti-chevron-down"></i>
                        </a>

                        <div class="collapse" id="sidebarRoles">
                            <ul class="nav flex-column ms-4">

                                <!-- Roles -->
                                <li class="nav-item">
                                    @can('roles.view')
                                        <a class="nav-link d-flex align-items-center"
                                            href="{{ route('admin.roles.index') }}">
                                            <i class="ti ti-shield me-1"></i>
                                            Roles
                                        </a>
                                    @endcan
                                </li>

                                <!-- Permissions -->
                                <li class="nav-item">
                                    <a class="nav-link d-flex align-items-center"
                                        href="{{ route('admin.permissions.index') }}">
                                        <i class="ti ti-key me-1"></i>
                                        Permissions
                                    </a>

                                </li>

                            </ul>

                        </div>
                    </li>

                </ul>
            </div>



            <div id="Settings" class="main-icon-menu-pane tab-pane" role="tabpanel" aria-labelledby="settings-tab">
                <div class="title-box">
                    <h6 class="menu-title">
                        <i class="ti ti-settings me-2 menu-icon"></i>
                        System Setting
                    </h6>
                </div>

                <ul class="nav flex-column">

                    <!-- App Banner -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-photo me-2 menu-icon"></i>
                            App Banner
                        </a>
                    </li>

                    <!-- Constants -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-adjustments-horizontal me-2 menu-icon"></i>
                            Constants
                        </a>
                    </li>

                    <!-- Mobile Settings -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-device-mobile me-2 menu-icon"></i>
                            Mobile Settings
                        </a>
                    </li>

                    <!-- Notifications -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-bell me-2 menu-icon"></i>
                            Notifications
                        </a>
                    </li>

                    <!-- Pages -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-file-text me-2 menu-icon"></i>
                            Pages
                        </a>
                    </li>

                    <!-- Tax -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-receipt-tax me-2 menu-icon"></i>
                            Tax
                        </a>
                    </li>

                    <!-- FAQ -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-help me-2 menu-icon"></i>
                            FAQ
                        </a>
                    </li>

                    <!-- Access Control -->
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="ti ti-shield-lock me-2 menu-icon"></i>
                            Access Control
                        </a>
                    </li>

                </ul>
            </div>

        </div>
        <!--end menu-body-->
    </div><!-- end main-menu-inner-->
</div>
