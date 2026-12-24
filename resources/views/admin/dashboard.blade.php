@extends('admin.layout.master')

@section('page-title')
    <h1>Dashboard Overview</h1>
@endsection

@section('content')
    <div class="container-fluid dashboard-page">

        <div class=" row g-4">

            <div class="col-xl-3 col-md-6">
                <div class="summary-card">
                    <p>Total Orders</p>
                    <h2>{{ number_format($totalOrders) }}</h2>
                    <span>All registered orders</span>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="summary-card">
                    <p>Total Revenue</p>
                    <h2>{{ number_format($totalRevenue) }} MMK</h2>
                    <span>Completed orders only</span>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="summary-card">
                    <p>Customers</p>
                    <h2>{{ number_format($totalCustomers) }}</h2>
                    <span>Customers who ordered</span>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="summary-card">
                    <p>Pizzas Sold</p>
                    <h2>{{ number_format($pizzasSold) }}</h2>
                    <span>From completed orders</span>
                </div>
            </div>

        </div>

        <div class="recent-orders-section">

            <div class="recent-orders-header">
                <h3>Recent Orders</h3>

                <a href="{{ route('admin#orderList') }}" class="view-all-btn">
                    View All
                </a>
            </div>

            <div class="table-responsive">

                <table class="table recent-orders-table">

                    <thead>
                        <tr>
                            <th>Order Code</th>
                            <th>Customer</th>
                            <th>Pizza</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentOrders as $order)
                            <tr>
                                <td>{{ $order->order_code }}</td>

                                <td>
                                    {{ $order->user->name ?? 'Unknown Customer' }}
                                </td>

                                <td>
                                    {{ $order->items->pluck('product_name')->implode(', ') ?: 'No items' }}
                                </td>

                                <td>
                                    {{ number_format($order->total_price) }} MMK
                                </td>

                                <td>
                                    <span class="status-badge status-{{ strtolower($order->status) }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="py-4 text-center">
                                    No orders found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection
