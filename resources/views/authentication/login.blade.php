@extends('authentication.layout.master');

@section('content')
    <section class="auth-page">

        <div class="auth-card">

            <h2 class="mb-4 text-center">
                Welcome Back 🍕
            </h2>

            <form method="post" action="{{ route('login') }}">
                @csrf
                <input type="email" class="mt-3 form-control  @error('email') is-invalid @enderror" placeholder="Email"
                    name="email" required>
                @error('email')
                    <small class="invalid-feedback">{{ $message }}</small>
                @enderror

                <input type="password" class="mt-3 form-control  @error('password') is-invalid @enderror"
                    placeholder="Password" name="password" required>
                @error('password')
                    <small class="invalid-feedback">{{ $message }}</small>
                @enderror

                <button class="mt-3 btn order-btn w-100">
                    Login
                </button>

                <div class="mt-3">
                    <a href="{{route('social#redirect','google')}}" class="shadow-sm border-dark btn btn-google btn-user btn-block">
                        <i class="fab fa-google fa-fw"></i> Login with Google
                    </a>
                    <a href="{{route('social#redirect','github')}}" class="shadow-sm btn border-dark btn-facebook btn-user btn-block">
                        <i class="fa-brands fa-github fa-fw"></i> Login with Github
                    </a>
                </div>

            </form>

            <div class="mt-4 text-center">

                Don't have an account?

                <a class="text-decoration-none" href="{{ route('register') }}">
                    Register
                </a>

            </div>


        </div>

    </section>
@endsection
