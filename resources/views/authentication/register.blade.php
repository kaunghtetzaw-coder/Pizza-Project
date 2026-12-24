@extends('authentication.layout.master');

@section('content')
    <section class="auth-page">

        <div class="auth-card">

            <h2 class="mb-4 text-center">

                Create Account

            </h2>

            <form method="post" action="{{ route('register') }}">
                @csrf
                <input class="mt-3 form-control @error('name') is-invalid @enderror" name="name" placeholder="Full Name..."
                    value="{{ old('name') }}" required>
                @error('name')
                    <small class="invalid-feedback">{{ $message }}</small>
                @enderror

                <input class="mt-3 form-control @error('email') is-invalid @enderror" name="email" placeholder="Email..." value="{{ old('email') }}" required>
                @error('email')
                    <small class="invalid-feedback">{{ $message }}</small>
                @enderror

                <input class="mt-3 form-control @error('phone') is-invalid @enderror" name="phone"
                    placeholder="Phone Number...09xxxxxxxxx" value="{{ old('phone') }}" required>
                @error('phone')
                    <small class="invalid-feedback">{{ $message }}</small>
                @enderror

                <input type="password" class="mt-3 form-control @error('password') is-invalid @enderror" name="password"
                    placeholder="Password..." required>
                @error('password')
                    <small class="invalid-feedback">{{ $message }}</small>
                @enderror

                <input required type="password" class="mt-3 form-control  @error('password_confirmation') is-invalid @enderror" name="password_confirmation" placeholder="Confirm Password...">
                @error('password_confirmation')
                    <small class="invalid-feedback">{{ $message }}</small>
                @enderror

                <button class="mt-3 btn order-btn w-100">
                    Register
                </button>

                <div class="mt-3 text-center">
                    <a class="small text-decoration-none" href="{{ route('login') }}">Already have an account? Login!</a>
                </div>
            </form>

        </div>

    </section>
@endsection
