
@extends('admin.layout.master')

@section('content')
    <div class="container-fluid admin-account-page py-4">

        {{-- TOP SECTION --}}
        <div class="admin-page-header">

            <div>
                <h3>User Management</h3>
                <p>Manage and monitor all registered user accounts.</p>
            </div>

            <a href="{{ route('account#List', ['accountType' => 'admin']) }}"
                class="user-list-btn">
                <i class="fa-solid fa-user-shield me-2"></i>
                Admin List
            </a>

        </div>

        {{-- STATISTICS AND SEARCH --}}
        <div class="row g-3 mb-4">

            <div class="col-lg-4 col-md-5">

                <div class="admin-count-card">

                    <div class="admin-count-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div>
                        <p>Total Users</p>
                        <h3>{{$accountData->total()}}</h3>
                    </div>

                </div>

            </div>

            <div class="col-lg-8 col-md-7">

                <div class="admin-search-card">

                    <form action="{{ route('account#List', ['accountType' => 'user']) }}"
                        method="get">

                        <div class="admin-search-wrapper">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input type="text"
                                name="searchKey"
                                value="{{ request('searchKey') }}"
                                placeholder="Search by name, email, phone...">

                            <button type="submit">
                                Search
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        {{-- USER TABLE --}}
        <div class="admin-table-card">

            <div class="admin-table-header">

                <div>
                    <h5>Registered User Accounts</h5>
                    <p>Overview of all registered users</p>
                </div>

                <span class="admin-total-badge">
                    {{$accountData->total()}} Users
                </span>

            </div>

            <div class="table-responsive">

                <table class="table admin-account-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Created Date</th>
                            <th>Platform</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($accountData as $item)

                            <tr id="user-row-{{ $item->id }}">

                                {{-- ID --}}
                                <td>
                                    <span class="admin-id">
                                        #{{ $item->id }}
                                    </span>
                                </td>

                                {{-- NAME --}}
                                <td>
                                    <div class="admin-user-info">

                                        <div class="admin-avatar">
                                            {{ strtoupper(substr($item->name ?? 'U', 0, 1)) }}
                                        </div>

                                        <span>{{ $item->name }}</span>

                                    </div>
                                </td>

                                {{-- EMAIL --}}
                                <td>
                                    <span class="admin-email">
                                        {{ $item->email }}
                                    </span>
                                </td>

                                {{-- ADDRESS --}}
                                <td>
                                    {{ $item->address ?? '-' }}
                                </td>

                                {{-- PHONE --}}
                                <td>
                                    {{ $item->phone ?? '-' }}
                                </td>

                                {{-- ROLE --}}
                                <td>
                                    <span class="admin-role-badge">
                                        <i class="fa-solid fa-user me-1"></i>
                                        {{ $item->role }}
                                    </span>
                                </td>

                                {{-- CREATED DATE --}}
                                <td>
                                    <span class="admin-date">
                                        {{ $item->created_at?->format('d M Y') ?? '-' }}
                                    </span>
                                </td>

                                {{-- PLATFORM --}}
                                <td>

                                    <div class="admin-platform">

                                        @if ($item->provider == 'github')
                                            <i class="fa-brands fa-github github-icon"></i>
                                            <span>GitHub</span>

                                        @elseif ($item->provider == 'google')
                                            <i class="fa-brands fa-google google-icon"></i>
                                            <span>Google</span>

                                        @else
                                            <i class="fa-solid fa-key local-icon"></i>
                                            <span>Local</span>
                                        @endif

                                    </div>

                                </td>

                                {{-- ACTIONS --}}
                                <td>

                                    <div class="admin-action-buttons">

                                        @if ($item->role !== 'superadmin')

                                            <button type="button"
                                                class="admin-delete-btn"
                                                title="Delete User"
                                                data-id="{{ $item->id }}">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9">

                                    <div class="admin-empty-state">

                                        <i class="fa-solid fa-users-slash"></i>

                                        <h5>No Users Found</h5>

                                        <p>
                                            There are no user accounts matching your search.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection


@section('script')
    <script>
        $(document).on('click', '.admin-delete-btn', function() {

            let userId = $(this).data('id');

            Swal.fire({
                title: 'Are you Certain?',
                text: "You won't be able to revert the deletion!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff6b00',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Delete User'

            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({

                        type: 'DELETE',

                        url: '/admin/account/delete/' + userId,

                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },

                        success: function(res) {

                            $('#user-row-' + userId)
                                .fadeOut(300, function() {
                                    $(this).remove();
                                });

                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted',
                                text: res.message,
                                timer: 1000,
                                showConfirmButton: false
                            });

                        },

                        error: function(xhr) {

                            Swal.fire({
                                icon: 'error',
                                title: 'Deletion Failed',
                                text: xhr.responseJSON?.message ||
                                    'Something went wrong!'
                            });

                        }

                    });

                }

            });

        });
    </script>
@endsection

