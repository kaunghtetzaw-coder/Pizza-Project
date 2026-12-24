@extends('admin.layout.masterProfile');

@section('profile-content')
    <div class="container py-5 password-edit-page">

        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <div class="password-edit-card">

                    <!-- Header -->
                    <div class="password-edit-header">

                        <a href="{{ route('admin#dashboard') }}" class="password-back-btn">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>

                        <div class="password-header-icon">
                            <i class="fa-solid fa-lock"></i>
                        </div>

                        <h2>Change Password</h2>
                        <p>Keep your account secure with a strong password</p>

                    </div>

                    <!-- Form Body -->
                    <div class="password-edit-body">

                        <div class="password-info">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>
                                Choose a strong password that you don't use elsewhere.
                            </span>
                        </div>

                        <form action="{{ route('profile#adminpassChange') }}" method="post">

                            @csrf

                            <!-- Old Password -->
                            <div class="mb-4">

                                <label class="password-label">Old Password</label>

                                <div class="password-input-wrapper">
                                    <i class="fa-solid fa-lock"></i>

                                    <input type="password" name="oldPassword" id="oldPassword"
                                        value="{{ old('oldPassword') }}"
                                        class="form-control @error('oldPassword') is-invalid @enderror"
                                        placeholder="Enter your old password..." required>
                                </div>

                                @error('oldPassword')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- New Password -->
                            <div class="mb-4">

                                <label class="password-label">New Password</label>

                                <div class="password-input-wrapper">
                                    <i class="fa-solid fa-key"></i>

                                    <input type="password" name="newPassword" id="newPassword"
                                        class="form-control @error('newPassword') is-invalid @enderror"
                                        placeholder="Enter your new password..." required>
                                </div>

                                @error('newPassword')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-4">

                                <label class="password-label">Confirm New Password</label>

                                <div class="password-input-wrapper">
                                    <i class="fa-solid fa-shield-halved"></i>

                                    <input type="password" name="confirmPassword" id="confirmPassword"
                                        class="form-control @error('confirmPassword') is-invalid @enderror"
                                        placeholder="Confirm your new password..." required>
                                </div>

                                @error('confirmPassword')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- Buttons -->
                            <div class="password-action-buttons">

                                <a href="{{ route('admin#dashboard') }}" class="password-cancel-btn">
                                    Cancel
                                </a>

                                <button type="submit" class="password-update-btn">
                                    <i class="fa-solid fa-check me-2"></i>
                                    Change Password
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>

    </div>
@endsection
