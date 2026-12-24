@extends('admin.layout.master')

@section('page-title')
    <h1>Order Management</h1>
@endsection
@section('content')
    <div class="container-fluid admin-order-page">

        <div class="admin-order-header">
            <div>
                <p>Manage customer orders and monitor their status.</p>
            </div>

            <div class="admin-order-count">
                <i class="fa-solid fa-receipt me-2"></i>
                Total Orders: {{ $orderlist->count() }}
            </div>

        </div>

        <div class="card admin-order-card">

            <div class="card-header admin-order-toolbar">
                <div class="row align-items-center g-3">

                    <div class="col-lg-5">

                        <div class="order-filter-buttons">

                            <a href="{{ route('admin#orderList', '') }}"
                                class="order-filter-btn {{ !request()->segment(3) || request()->segment(3) != 'rejected' ? 'active' : '' }}">

                                <i class="fa-solid fa-list me-2"></i>
                                All Orders

                            </a>

                            <a href="{{ route('admin#orderList', 'rejected') }}" class="order-filter-btn rejected-filter">

                                <i class="fa-solid fa-ban me-2"></i>
                                Rejected Orders

                            </a>

                        </div>

                    </div>

                    <div class="col-lg-7">

                        <form action="{{ route('admin#orderList', '') }}" method="GET">

                            <div class="input-group order-search">

                                <input type="text" class="form-control" value="{{ request('orderCode') }}"
                                    name="orderCode" placeholder="Search by order code...">

                                <button type="submit" class="btn">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>

                                @if (request('orderCode'))
                                    <a href="{{ route('admin#orderList', '') }}" class="btn btn-clear-search">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                @endif

                            </div>

                        </form>

                    </div>

                </div>

            </div>

            <div class="p-0 card-body">

                <div class="table-responsive">

                    <table class="table mb-0 admin-order-table">

                        <thead>
                            <tr>
                                <th>Order Code</th>
                                <th>Order Date</th>
                                <th>Customer Name</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($orderlist as $item)
                                <tr>

                                    <td>
                                        <a href="{{ route('admin#orderDetail', $item->order_code) }}"
                                            class="admin-order-code">

                                            {{ $item->order_code }}

                                        </a>
                                    </td>

                                    <td>

                                        <div class="order-date">
                                            <i class="fa-regular fa-calendar me-2"></i>
                                            {{ $item->created_at->format('d M Y') }}
                                        </div>

                                        <small class="text-muted ms-4">
                                            {{ $item->created_at->format('h:i A') }}
                                        </small>

                                    </td>

                                    <td>
                                        <div class="customer-name">
                                            <i class="fa-solid fa-user-circle me-2"></i>
                                            {{ $item->user->name }}
                                        </div>
                                    </td>

                                    <td>

                                        @if ($item->status == 'success')
                                            <span class="admin-order-status status-success">
                                                <i class="fa-solid fa-circle-check me-1"></i>
                                                Success
                                            </span>
                                        @elseif ($item->status == 'preparing')
                                            <span class="admin-order-status status-preparing">
                                                <i class="fa-solid fa-clock me-1"></i>
                                                Preparing
                                            </span>
                                        @elseif ($item->status == 'rejected')
                                            <span class="admin-order-status status-rejected">
                                                <i class="fa-solid fa-circle-xmark me-1"></i>
                                                Rejected
                                            </span>
                                        @else
                                            <span class="admin-order-status status-pending">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        @endif

                                    </td>

                                    <td class="text-center">

                                        <a href="{{ route('admin#orderDetail', $item->order_code) }}"
                                            class="btn btn-order-view" title="View Order Details">

                                            <i class="fa-solid fa-eye me-1"></i>
                                            View

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6">

                                        <div class="empty-admin-order">

                                            <i class="fa-solid fa-box-open"></i>

                                            <h5>No Orders Found</h5>

                                            <p>
                                                There are no orders matching your search.
                                            </p>

                                        </div>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <span class="justify-content-end d-flex">{{ $orderlist->links() }}</span>

        </div>

    </div>
@endsection
