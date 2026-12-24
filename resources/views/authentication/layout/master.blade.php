<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Paradise</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('user_template/css/style.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav class="bg-white shadow-sm navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold logo" href="#">
                🍕 Pizza Paradise
            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user#home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user#menu') }}">Menu</a>
                    </li>

                    {{-- @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user#contactPage') }}">Contact</a>
                        </li>
                    @endauth --}}

                    {{-- <li class="nav-item">

                        @auth
                            <div class="nav-item dropdown ms-3">
                                <a href="#" class="my-auto mt-2 nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                    <img src="#" style="width: 50px" class="img-profile rounded-circle"
                                        alt="">
                                    <span>Name</span>
                                </a>
                                <div class="m-0 dropdown-menu rounded-1">
                                    <a href="#" class="my-2 dropdown-item">Edit Profile</a>
                                    <a href="#" class="my-2 dropdown-item">Change Password</a>
                                    <a href="#" class="my-2 dropdown-item">
                                        <form action="#" method="post">
                                            @csrf
                                            <input type="submit" value="Logout"
                                                class="mb-3 rounded btn btn-outline-success w-100">
                                        </form>
                                    </a>
                                </div>
                            </div>
                        @endauth
                    </li> --}}
                </ul>

                @auth
                    <button class="btn order-btn ms-lg-3">
                        Cart (0)
                    </button>
                @endauth
            </div>

        </div>
    </nav>

    @yield('content')

    <!-- FOOTER -->

    {{-- <footer class="footer-section">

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
                            <i class="bi bi-twitter-x"></i>
                        </a>

                        <a href="#">
                            <i class="bi bi-facebook"></i>
                        </a>

                        <a href="#">
                            <i class="bi bi-instagram"></i>
                        </a>

                    </div>

                </div>

                <!-- RECENT SPECIALS -->

                <div class="col-lg-4 col-md-6">

                    <h4 class="footer-title">
                        RECENT SPECIALS
                    </h4>

                    <div class="footer-blog">

                        <img src="assets/images/pizza1.jpg" alt="Pizza">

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

                        <img src="assets/images/pizza2.jpg" alt="Pizza">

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

    </footer> --}}

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('user_template/js/script.js') }}"></script>

</body>

</html>
