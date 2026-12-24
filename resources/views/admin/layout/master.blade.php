<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pizza Paradise Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('admin_template/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_template/css/profile.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <div class="wrapper">

        <!-- MOBILE OVERLAY -->
        <div class="sidebar-overlay"></div>

        <!-- SIDEBAR -->

        <aside class="sidebar sticky-top">

            <!-- LOGO -->
            <div class="logo">
                🍕 Pizza Paradise
            </div>

            <!-- SCROLLABLE MENU WRAPPER -->
            <div class="sidebar-menu-wrapper">

                <!-- ACTUAL SCROLL CONTAINER -->
                <div class="sidebar-menu-scroll" id="sidebarMenuScroll">

                    <ul class="sidebar-menu">

                        <li class="{{ request()->routeIs('admin#dashboard') ? 'active' : '' }}">
                            <a href="{{ route('admin#dashboard') }}">
                                <i class="fa-solid fa-chart-pie"></i>
                                Dashboard
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('admin#categoryList') ? 'active' : '' }}">
                            <a href="{{ route('admin#categoryList') }}">
                                <i class="fa-solid fa-layer-group"></i>
                                Category
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('admin#ingredientList') ? 'active' : '' }}">
                            <a href="{{ route('admin#ingredientList') }}">
                                <i class="fa-solid fa-carrot"></i>
                                Ingredients
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('admin#createPage') ? 'active' : '' }}">
                            <a href="{{ route('admin#createPage') }}">
                                <i class="fa-solid fa-circle-plus"></i>
                                Add Products
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('admin#productList') ? 'active' : '' }}">
                            <a href="{{ route('admin#productList') }}">
                                <i class="fa-solid fa-pizza-slice"></i>
                                Products
                            </a>
                        </li>

                        @if (Auth::user()->role == 'superadmin')
                            <li class="{{ request()->routeIs('payment#list') ? 'active' : '' }}">
                                <a href="{{ route('payment#list') }}">
                                    <i class="fa-solid fa-credit-card"></i>
                                    Payment
                                </a>
                            </li>
                        @endif

                            <li class="{{request()->routeIs('admin#orderList') ? 'active' : '' }}">
                                <a href="{{route('admin#orderList')}}">
                                    <i class="fa-solid fa-receipt"></i>
                                    Order Board
                                </a>
                            </li>

                            <li class="{{request()->routeIs('admin#salesReport') ? 'active' : '' }}">
                                <a href="{{route('admin#salesReport')}}">
                                    <i class="fa-solid fa-chart-column"></i>
                                    Reports
                                </a>
                            </li>

                            {{-- ADD MORE MENU ITEMS HERE --}}

                    </ul>

                </div>

                <!-- SCROLL INDICATOR -->
                <div class="sidebar-scroll-hint" id="sidebarScrollHint">
                    <i class="fa-solid fa-angles-down"></i>
                    <span>Scroll for more</span>
                </div>

            </div>

            <!-- LOGOUT -->
            <ul class="sidebar-logout">
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </button>
                    </form>
                </li>
            </ul>

        </aside>


        <!-- MAIN CONTENT -->
        <main class="main-content">

            <!-- TOP NAVBAR -->
            <nav class="top-navbar navbar navbar-expand">

                <div class="container-fluid">

                    <div class="d-flex align-items-center">

                        <button class="menu-toggle me-3">
                            <i class="fa-solid fa-bars"></i>
                        </button>

                        <h2 class="mb-0 page-title">
                            @yield('page-title')
                        </h2>

                    </div>

                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item dropdown no-arrow">

                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">

                                <span class="text-gray-600 me-2 d-none d-lg-inline small">
                                    {{ auth()->user()->name }}
                                </span>

                                <img class="img-profile rounded-circle"
                                    src="{{ Auth::user()->profile != null
                                        ? asset('admin_img/' . Auth::user()->profile)
                                        : asset('defult images/profile.jpg') }}">

                            </a>

                            <div class="shadow dropdown-menu dropdown-menu-end">

                                <a class="dropdown-item" href="{{ route('profile#editadminPage') }}">
                                    <i class="fas fa-user fa-sm fa-fw me-2"></i>
                                    Profile
                                </a>

                                @if (Auth::user()->role == 'superadmin')
                                    <a class="dropdown-item" href="{{ route('account#createAdminPage') }}">
                                        <i class="fas fa-user-shield fa-sm fa-fw me-2"></i>
                                        Add New Admin Account
                                    </a>

                                    <a class="dropdown-item"
                                        href="{{ route('account#List', ['accountType' => 'admin']) }}">
                                        <i class="fas fa-users fa-sm fa-fw me-2"></i>
                                        Admin List
                                    </a>

                                    <a class="dropdown-item"
                                        href="{{ route('account#List', ['accountType' => 'user']) }}">
                                        <i class="fas fa-users fa-sm fa-fw me-2"></i>
                                        User List
                                    </a>
                                @endif

                                <a class="dropdown-item" href="{{ route('profile#adminpasswordPage') }}">
                                    <i class="fas fa-lock fa-sm fa-fw me-2"></i>
                                    Change Password
                                </a>

                                <div class="dropdown-divider"></div>

                                <div class="px-3">

                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf

                                        <button class="btn btn-dark w-100">
                                            Logout
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </li>

                    </ul>

                </div>

            </nav>

            <!-- PAGE CONTENT -->
            @yield('content')

        </main>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    @yield('script')

    <script src="{{ asset('admin_template/js/script.js') }}"></script>
</body>

</html>
