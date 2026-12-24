@extends('admin.layout.masterProfile');

@section('profile-content')
    <div class="container py-5 profile-edit-page">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <div class="profile-edit-card">

                    <!-- Header -->
                    <div class="profile-edit-header">
                        <a href="{{ route('admin#dashboard') }}" class="profile-back-btn">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>

                        <div class="header-icon">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>

                        <h2>Edit Profile</h2>
                        <p>Update your personal information</p>
                    </div>

                    <!-- Form -->
                    <div class="profile-edit-body">

                        <form action="{{ route('profile#updateadmin') }}" method="post" enctype="multipart/form-data">

                            @csrf

                            <!-- Profile Image -->
                            <div class="profile-image-section">

                                <div class="profile-image-wrapper">

                                    <img id="output"
                                        src="{{ Auth::user()->profile != null
                                            ? asset('admin_img/' . Auth::user()->profile)
                                            : asset('defult images/profile.jpg') }}"
                                        class="profile-img">

                                    <label for="profileUpload" class="upload-icon">
                                        <i class="fa-solid fa-camera"></i>
                                    </label>

                                </div>

                                <h5>{{ Auth::user()->name }}</h5>
                                <p>Choose a new profile picture</p>

                                <input type="file" name="image" id="profileUpload"
                                    class="form-control profile-file-input
                                @error('image') is-invalid @enderror"
                                    accept="image/*" onchange="loadFile(event)">

                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <div class="profile-divider"></div>

                            <!-- Name -->
                            <div class="mb-3">
                                <label class="profile-label">Full Name</label>

                                <div class="profile-input-wrapper">
                                    <i class="fa-regular fa-user"></i>

                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Enter your name" value="{{ old('name', Auth::user()->name) }}">
                                </div>

                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="profile-label">Email Address</label>

                                <div class="profile-input-wrapper">
                                    <i class="fa-regular fa-envelope"></i>

                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Enter your email" value="{{ old('email', Auth::user()->email) }}">
                                </div>

                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label class="profile-label">Phone Number</label>

                                <div class="profile-input-wrapper">
                                    <i class="fa-solid fa-phone"></i>

                                    <input type="text" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror" placeholder="09xxxxxxxxx"
                                        value="{{ old('phone', Auth::user()->phone) }}">
                                </div>

                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="mb-4">
                                <label class="profile-label">Address</label>

                                <div class="profile-input-wrapper">
                                    <i class="fa-solid fa-location-dot"></i>

                                    <input type="text" name="address"
                                        class="form-control @error('address') is-invalid @enderror"
                                        placeholder="Enter your address"
                                        value="{{ old('address', Auth::user()->address) }}">
                                </div>

                                @error('address')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="profile-action-buttons">

                                <a href="{{ route('user#home') }}" class="profile-cancel-btn">
                                    Cancel
                                </a>

                                <button type="submit" class="profile-update-btn">
                                    <i class="fa-solid fa-check me-2"></i>
                                    Update Profile
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
