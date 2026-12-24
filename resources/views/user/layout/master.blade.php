<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Paradise</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" />


    <link rel="stylesheet" href="{{ asset('user_template/css/style.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav class="bg-white shadow-sm navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold logo" href="#">
                🍕 Pizza Paradise
            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user#home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user#menu') }}">Menu</a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user#orderList') }}">My Order</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user#contactPage') }}">Contact</a>
                        </li>


                        <li class="nav-item dropdown ms-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                                data-bs-toggle="dropdown">

                                <img src="{{ Auth::user()->profile != null ? asset('user_img/' . Auth::user()->profile) : asset('defult images/profile.jpg') }}" class="rounded-circle me-2" width="40" height="40">

                                <span>{{ Auth::user()->name }}</span>
                            </a>

                            <ul class="border-0 shadow dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="py-2 dropdown-item" href="{{route('profile#editUserPage')}}">
                                        <i class="fa-solid fa-user me-2"></i>
                                        Edit Profile
                                    </a>
                                </li>

                                <li>
                                    <a class="py-2 dropdown-item" href="{{route('profile#passwordPage')}}">
                                        <i class="fa-solid fa-lock me-2"></i>
                                        Change Password
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="py-2 dropdown-item text-danger">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item ms-3">
                            <a href="{{route('user#cartList')}}" class="btn order-btn">
                                Cart ({{ $cartCount}})
                            </a>
                        </li>
                    @else
                        <li class="nav-item ms-3">
                            <a href="{{ route('login') }}" class="btn order-btn">
                                Login & Order
                            </a>
                        </li>

                    @endauth

                </ul>

            </div>

        </div>
    </nav>

    @yield('content')

    <!-- FOOTER -->

    <footer class="footer-section">

        <div class="container">

            <div class="row gy-5">

                <!-- ABOUT -->

                <div class="col-lg-3 col-md-6">

                    <h4 class="footer-title">
                        ABOUT US
                    </h4>

                    <p class="footer-text">
                        Pizza Paradise delivers freshly baked pizzas,
                        premium ingredients, and unforgettable flavors.
                        We bring restaurant-quality meals directly to
                        your doorstep.
                    </p>

                    <div class="social-links">

                        <a href="#">
                            <i class="fa-brands fa-x-twitter fa-xl"></i>
                        </a>

                        <a href="#">
                            <i class="fa-brands fa-facebook fa-2xl"></i>
                        </a>

                        <a href="#">
                            <i class="fa-brands fa-instagram fa-2xl"></i>
                        </a>

                    </div>

                </div>

                <!-- RECENT SPECIALS -->

                <div class="col-lg-4 col-md-6">

                    <h4 class="footer-title">
                        RECENT SPECIALS
                    </h4>

                    <div class="footer-blog">

                        <img src="{{ asset('defult images/pizza.jpg') }}" alt="Pizza">

                        <div>

                            <h6>
                                Pepperoni Deluxe Special
                            </h6>

                            <small>
                                Available Daily • Chef's Choice
                            </small>

                        </div>

                    </div>

                    <div class="footer-blog">

                        <img src="{{ asset('defult images/chicken suprem.jpg') }}" alt="Pizza">

                        <div>

                            <h6>
                                Chicken Supreme Combo
                            </h6>

                            <small>
                                Buy 1 Get 1 Every Friday
                            </small>

                        </div>

                    </div>

                </div>

                <!-- SERVICES -->

                <div class="col-lg-2 col-md-6">

                    <h4 class="footer-title">
                        SERVICES
                    </h4>

                    <ul class="footer-links">

                        <li>
                            <a href="#">
                                Fresh Pizza
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Fast Delivery
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Online Order
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Catering
                            </a>
                        </li>

                        <li>
                            <a href="#">
                                Family Deals
                            </a>
                        </li>

                    </ul>

                </div>

                <!-- CONTACT -->

                <div class="col-lg-3 col-md-6">

                    <h4 class="footer-title">
                        HAVE QUESTIONS?
                    </h4>

                    <div class="contact-item">

                        <i class="bi bi-geo-alt-fill"></i>

                        <span>
                            123 Pizza Street,
                            Downtown City,
                            New York
                        </span>

                    </div>

                    <div class="contact-item">

                        <i class="bi bi-telephone-fill"></i>

                        <span>
                            +1 555 123 4567
                        </span>

                    </div>

                    <div class="contact-item">

                        <i class="bi bi-envelope-fill"></i>

                        <span>
                            info@pizzaparadise.com
                        </span>

                    </div>

                </div>

            </div>

            <hr class="footer-divider">

            <div class="footer-bottom">

                <p>
                    © 2026 Pizza Paradise. All Rights Reserved.
                </p>

            </div>

        </div>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('user_template/js/script.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</body>

@yield('script');

</html>
