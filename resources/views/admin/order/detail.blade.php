@extends('admin.layout.master')

@section('content')

    <div class="container-fluid">

        <a href="{{ route('admin#orderList') }}" class="text-dark">
            <i class="fa-solid fa-arrow-left-long"></i> Back
        </a>

        <h4 class="my-4">Order Details</h4>

        <div class="row">

            <div class="mb-4 col-md-6">
                <div class="shadow-sm card">
                    <div class="card-header">
                        <h5 class="mb-0">Customer Information</h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3 d-flex justify-content-between">
                            <span>Customer Name</span>
                            <strong>{{ $orderData->user->name }}</strong>
                        </div>

                        <div class="mb-3 d-flex justify-content-between">
                            <span>Phone</span>
                            <strong>{{ $orderData->user->phone }}</strong>
                        </div>

                        <div class="mb-3 d-flex justify-content-between">
                            <span>Address</span>
                            <strong>{{ $orderData->user->address}}</strong>
                        </div>

                        <div class="mb-3 d-flex justify-content-between">
                            <span>Order Code</span>
                            <strong>{{ $orderData->order_code }}</strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span>Order Date</span>
                            <strong>
                                {{ \Carbon\Carbon::parse($orderData->created_at)->format('d M Y, h:i A') }}
                            </strong>
                        </div>

                    </div>
                </div>
            </div>

            {{-- PAYMENT INFORMATION --}}
            <div class="mb-4 col-md-6">
                <div class="shadow-sm card">

                    <div class="card-header">
                        <h5 class="mb-0">Payment Information</h5>
                    </div>

                    <div class="card-body">

                        @if (isset($historyData[0]))
                            <div class="mb-3 d-flex justify-content-between">
                                <span>Total Amount</span>
                                <strong>
                                    {{ number_format($historyData[0]['total_amount']) }} MMK
                                </strong>
                            </div>

                            <div class="mb-3 d-flex justify-content-between">
                                <span>Payment Account</span>
                                <strong>{{ $historyData[0]['account_type'] }}</strong>
                            </div>

                            <div class="mb-3 d-flex justify-content-between">
                                <span>Payment Phone</span>
                                <strong>{{ $historyData[0]['phone'] }}</strong>
                            </div>

                            <div class="mb-3 d-flex justify-content-between">
                                <span>Payment Date</span>
                                <strong>
                                    {{ \Carbon\Carbon::parse($historyData[0]['created_at'])->format('d M Y, h:i A') }}
                                </strong>
                            </div>

                            <div class="mt-3">
                                <p class="mb-2">Payment Screenshot</p>

                                @if ($historyData[0]['payslip_image'])
                                    <img src="{{ asset('payslipImage/' . $historyData[0]['payslip_image']) }}"
                                        class="payment-image" alt="Payment Screenshot">
                                @else
                                    <p>No payment screenshot.</p>
                                @endif
                            </div>
                        @else
                            <p class="mb-0 text-muted">No payment information found.</p>
                        @endif

                    </div>
                </div>
            </div>

        </div>

        {{-- ORDER PRODUCTS --}}
        <div class="mb-4 shadow-sm card">

            <div class="card-header">
                <h5 class="mb-0">Ordered Products</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table text-center align-middle table-bordered">

                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($orderBoard as $item)
                                <tr>
                                    <td>
                                        <img src="{{ asset('product_img/' . $item->product->image) }}" class="order-product-image"
                                            alt="{{ $item->name }}">
                                    </td>

                                    <td>{{ $item->product->name }}</td>

                                    <td>{{ $item->quantity }}</td>

                                    <td>{{ number_format($item->price) }} MMK</td>

                                    <td>{{ number_format($item->sub_total) }} MMK</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">No products found.</td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- ORDER ACTIONS --}}
            <div class="card-footer text-end">

                @if ($orderData->status == 'success')
                    <span class="text-success fw-bold">
                        Order Confirmed
                    </span>
                @elseif($orderData->status == 'rejected')
                    <span class="text-danger fw-bold">
                        Order Rejected
                    </span>
                @else
                    <button type="button" class="btn btn-success" id="btn-order-confirm">
                        Confirm Order
                    </button>

                    <button type="button" class="btn btn-danger" id="btn-order-reject">
                        Reject Order
                    </button>
                @endif

            </div>

        </div>

    </div>

@endsection


@section('script')
    <script>
        // CONFIRM ORDER
        $('#btn-order-confirm').click(function() {

            Swal.fire({
                title: 'Confirm Order?',
                text: 'Are you sure you want to confirm this order?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Confirm',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {

                    let data = [];

                    $('#productTable tbody tr').each(function() {

                        let productId = $(this).find('.productId').val();
                        let count = $(this).find('.qty').text();

                        if (productId) {
                            data.push({
                                productId: productId,
                                count: count
                            });
                        }

                    });

                    $.ajax({
                        url: '/admin/order/accept',
                        type: 'GET',
                        data: {
                            data: data,
                            orderCode: '{{ $orderData->order_code }}'
                        },
                        success: function() {

                            Swal.fire({
                                title: 'Success!',
                                text: 'Order confirmed successfully.',
                                icon: 'success'
                            }).then(() => {
                                window.location.href = '/admin/order/list';
                            });

                        },
                        error: function() {
                            Swal.fire(
                                'Error!',
                                'Something went wrong.',
                                'error'
                            );
                        }
                    });

                }

            });

        });


        // REJECT ORDER
        $('#btn-order-reject').click(function() {

            Swal.fire({
                title: 'Reject Order?',
                text: 'Are you sure you want to reject this order?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Reject',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: '/admin/order/reject',
                        type: 'GET',
                        data: {
                            orderCode: '{{ $orderData->order_code }}'
                        },
                        success: function() {

                            Swal.fire({
                                title: 'Rejected!',
                                text: 'Order rejected successfully.',
                                icon: 'success'
                            }).then(() => {
                                window.location.href = '/admin/order/list';
                            });

                        },
                        error: function() {
                            Swal.fire(
                                'Error!',
                                'Something went wrong.',
                                'error'
                            );
                        }
                    });

                }

            });

        });
    </script>
@endsection
