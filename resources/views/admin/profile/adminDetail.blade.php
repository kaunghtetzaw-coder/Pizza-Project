@extends('admin.layout.masterProfile');

@section('profile-content')
    <div class="container  admin-detail-page">

        <!-- Page Header -->
        <div class="admin-detail-top">

            <div>
                <h3>Administrator Details</h3>
                <p>View administrator account information</p>
            </div>

            <a href="{{ route('account#List', ['accountType' => 'admin']) }}" class="admin-detail-back">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Back to Admin List
            </a>

        </div>

        <!-- Profile Card -->
        <div class="admin-detail-card">

            <div class="row g-0">

                <!-- LEFT PROFILE SECTION -->
                <div class="col-lg-4">

                    <div class="admin-detail-profile">

                        <div class="admin-detail-image-wrapper">

                            <img src="{{ $adminData->profile ? asset('/admin_img/' . $adminData->profile) : asset('defult images/profile.jpg') }}"
                                alt="Admin Profile" class="admin-detail-image" id="output">

                        </div>

                        <h4>{{ $adminData->name }}</h4>

                        <p>{{ $adminData->email }}</p>

                        <span class="admin-detail-role">
                            <i class="fa-solid fa-shield-halved me-1"></i>
                            {{ $adminData->role }}
                        </span>

                        <div class="admin-profile-divider"></div>

                        <div class="admin-profile-meta">

                            <div>
                                <i class="fa-solid fa-id-card"></i>
                                <span>Account ID: #{{ $adminData->id }}</span>
                            </div>

                            <div>
                                <i class="fa-regular fa-calendar"></i>
                                <span>
                                    Joined {{ $adminData->created_at->format('d M Y') }}
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- RIGHT INFORMATION SECTION -->
                <div class="col-lg-8">

                    <div class="admin-detail-information">

                        <div class="admin-information-heading">
                            <div>
                                <h5>Personal Information</h5>
                                <p>Administrator contact details</p>
                            </div>

                            <div class="admin-information-icon">
                                <i class="fa-solid fa-user-gear"></i>
                            </div>
                        </div>

                        <!-- Name -->
                        <div class="admin-info-item">

                            <div class="admin-info-icon">
                                <i class="fa-regular fa-user"></i>
                            </div>

                            <div>
                                <label>Full Name</label>
                                <p>{{ $adminData->name }}</p>
                            </div>

                        </div>

                        <!-- Email -->
                        <div class="admin-info-item">

                            <div class="admin-info-icon">
                                <i class="fa-regular fa-envelope"></i>
                            </div>

                            <div>
                                <label>Email Address</label>
                                <p>{{ $adminData->email }}</p>
                            </div>

                        </div>

                        <!-- Phone -->
                        <div class="admin-info-item">

                            <div class="admin-info-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>

                            <div>
                                <label>Phone Number</label>
                                <p>{{ $adminData->phone ?: 'Not provided' }}</p>
                            </div>

                        </div>

                        <!-- Address -->
                        <div class="admin-info-item">

                            <div class="admin-info-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>

                            <div>
                                <label>Address</label>
                                <p>{{ $adminData->address ?: 'Not provided' }}</p>
                            </div>

                        </div>

                        <!-- Role -->
                        <div class="admin-info-item">

                            <div class="admin-info-icon">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>

                            <div>
                                <label>Account Role</label>
                                <p class="text-capitalize">{{ $adminData->role }}</p>
                            </div>

                        </div>

                        <!-- Created Date -->
                        <div class="admin-info-item">

                            <div class="admin-info-icon">
                                <i class="fa-regular fa-clock"></i>
                            </div>

                            <div>
                                <label>Account Created</label>
                                <p>{{ $adminData->created_at->format('d F Y') }}</p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
