
@extends('user.layout.master')

@section('content')

<div class="container order-history-page">

    <!-- PAGE HEADER -->
    <div class="mb-4 order-header">
        <div>
            <h2>My Orders</h2>
            <p>Track and manage your pizza orders.</p>
        </div>

        <div class="order-count">
            <i class="fa-solid fa-receipt me-2"></i>
            Total Orders: {{ count($order) }}
        </div>
    </div>


    <!-- ORDER TABLE -->
    <div class="card order-card">

        <div class="card-header order-card-header">
            <h5 class="mb-0">
                <i class="fa-solid fa-clock-rotate-left me-2"></i>
                Order History
            </h5>
        </div>

        <div class="p-0 card-body">

            <div class="table-responsive">

                <table class="table mb-0 order-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Order Date</th>
                            <th>Order Code</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($order as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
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
                                    <span class="order-code">
                                        {{ $item->order_code }}
                                    </span>
                                </td>

                                <td>

                                    @if ($item->status == 'success')

                                        <span class="order-status status-success">
                                            <i class="fa-solid fa-circle-check me-1"></i>
                                            Success
                                        </span>

                                    @elseif ($item->status == 'preparing')

                                        <span class="order-status status-preparing">
                                            <i class="fa-solid fa-clock me-1"></i>
                                            Preparing
                                        </span>

                                    @elseif ($item->status == 'rejected')

                                        <span class="order-status status-rejected">
                                            <i class="fa-solid fa-circle-xmark me-1"></i>
                                            Rejected
                                        </span>

                                    @else

                                        <span class="order-status status-pending">
                                            <i class="fa-solid fa-hourglass-half me-1"></i>
                                            {{ ucfirst($item->status) }}
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4">

                                    <div class="empty-order">

                                        <i class="fa-solid fa-box-open"></i>

                                        <h5>No Orders Yet</h5>

                                        <p>
                                            You haven't placed any orders.
                                            Start exploring our pizza collection!
                                        </p>

                                        <a href="{{ route('user#menu') }}"
                                            class="btn btn-order-menu">
                                            <i class="fa-solid fa-pizza-slice me-2"></i>
                                            Explore Menu
                                        </a>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
