@extends('admin.layout.masterProfile')

@section('profile-content')
    <div class="container py-5 create-admin-page">

        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <div class="create-admin-card">

                    <!-- Header -->
                    <div class="create-admin-header">

                        <a href="{{ route('admin#dashboard') }}" class="create-admin-back-btn">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>

                        <a href="{{ route('account#List',['accountType'=>'admin']) }}" class="admin-list-btn">
                            <i class="fa-solid fa-users me-2"></i>
                            Admin List
                        </a>

                        <div class="create-admin-icon">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>

                        <h2>New Admin Account</h2>

                        <p>Create a new administrator account</p>

                    </div>

                    <!-- Form Body -->
                    <div class="create-admin-body">

                        <form action="{{ route('account#createAdmin') }}" method="post">

                            @csrf

                            <!-- Name -->
                            <div class="mb-4">

                                <label class="create-admin-label">
                                    Full Name
                                </label>

                                <div class="create-admin-input-wrapper">

                                    <i class="fa-regular fa-user"></i>

                                    <input type="text" name="name" value="{{ old('name') }}"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Enter administrator name...">

                                </div>

                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Email -->
                            <div class="mb-4">

                                <label class="create-admin-label">
                                    Email Address
                                </label>

                                <div class="create-admin-input-wrapper">

                                    <i class="fa-regular fa-envelope"></i>

                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Enter email address...">

                                </div>

                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Password -->
                            <div class="mb-4">

                                <label class="create-admin-label">
                                    Password
                                </label>

                                <div class="create-admin-input-wrapper">

                                    <i class="fa-solid fa-lock"></i>

                                    <input type="password" name="password" id="adminPassword"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Create a password...">


                                </div>

                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-4">

                                <label class="create-admin-label">
                                    Confirm Password
                                </label>

                                <div class="create-admin-input-wrapper">

                                    <i class="fa-solid fa-shield-halved"></i>

                                    <input type="password" name="confirmPassword" id="confirmAdminPassword"
                                        class="form-control @error('confirmPassword') is-invalid @enderror"
                                        placeholder="Confirm your password...">

                                </div>

                                @error('confirmPassword')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Submit Button -->
                            <div class="create-admin-actions">

                                <button type="submit" class="create-admin-submit-btn">

                                    <i class="fa-solid fa-user-plus me-2"></i>
                                    Create Admin Account

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>

    </div>
@endsection

@if (Session::has('success'))
    @section('script-code')
        <script>
            Swal.fire({
                title: "Success",
                html: "Admin created sucessfully...",
                timer: 2000,
                timerProgressBar: true,
                icon: "success",
            });
        </script>
    @endsection
@endif
