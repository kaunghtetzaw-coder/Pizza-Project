
@extends('user.layout.master')

@section('content')

<div class="container payment-page">

    <!-- PAGE HEADER -->
    <div class="mb-4">
        <h2 class="payment-title">Complete Your Payment</h2>
        <p class="payment-subtitle">
            Provide your delivery information and upload your payment screenshot.
        </p>
    </div>

    <div class="row g-4">

        <!-- PAYMENT METHODS -->
        <div class="col-lg-4 col-md-5">

            <div class="card payment-card h-100">

                <div class="payment-card-header">
                    <i class="fa-solid fa-wallet me-2"></i>
                    Available Payment Methods
                </div>

                <div class="p-4 card-body">

                    @forelse ($payments as $item)

                        <div class="payment-method">

                            <div class="payment-method-name">
                                <i class="fa-solid fa-building-columns me-2"></i>
                                {{ $item->account_type }}
                            </div>

                            <div class="mt-2">
                                <small class="text-muted">Account Name</small>
                                <div class="fw-semibold">
                                    {{ $item->account_name }}
                                </div>
                            </div>

                            <div class="payment-account">
                                <small class="text-muted">Account Number</small>
                                <div class="fw-bold">
                                    {{ $item->account_number }}
                                </div>
                            </div>

                        </div>

                    @empty

                        <div class="empty-payment">
                            <i class="mb-3 fa-solid fa-wallet fa-2x"></i>
                            <p>No payment methods available.</p>
                        </div>

                    @endforelse

                </div>
            </div>
        </div>


        <!-- PAYMENT FORM -->
        <div class="col-lg-8 col-md-7">

            <div class="card payment-card">

                <div class="payment-card-header">
                    <i class="fa-solid fa-receipt me-2"></i>
                    Payment Information
                </div>

                <div class="p-4 card-body">

                    <form action="{{route('user#paymentPost')}}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <!-- CUSTOMER INFORMATION -->
                        <h5 class="mb-3 fw-bold">
                            <i class="fa-solid fa-user me-2 text-warning"></i>
                            Customer Information
                        </h5>

                        <div class="row g-3">

                            <div class="col-lg-4 col-md-12">
                                <label class="payment-label">Customer Name</label>

                                <input type="text"
                                    name="name"
                                    value="{{ Auth::user()->name }}"
                                    readonly
                                    class="form-control @error('name') is-invalid @enderror">

                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-lg-4 col-md-12">
                                <label class="payment-label">Phone Number</label>

                                <input type="text"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="09xxxxxxxx">

                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-lg-4 col-md-12">
                                <label class="payment-label">Delivery Address</label>

                                <input type="text"
                                    name="address"
                                    value="{{ old('address') }}"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Enter your address">

                                @error('address')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <hr class="my-4">

                        <!-- PAYMENT SELECTION -->
                        <h5 class="mb-3 fw-bold">
                            <i class="fa-solid fa-money-bill-transfer me-2 text-warning"></i>
                            Payment Details
                        </h5>

                        <div class="row g-3">

                            <div class="col-12">

                                <label class="payment-label">Select Payment Method</label>

                                <select name="paymentType"
                                    class="form-select @error('paymentType') is-invalid @enderror">

                                    <option value="">Choose Payment Method...</option>

                                    @foreach ($payments as $item)
                                        <option value="{{ $item->id }}"
                                            @selected(old('paymentType') == $item->id)>
                                            {{ $item->account_type }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('paymentType')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>

                            <!-- PAYMENT SCREENSHOT -->
                            <div class="col-12">

                                <label class="payment-label">
                                    Upload Payment Screenshot
                                </label>

                                <input type="file"
                                    name="image"
                                    id="paymentImage"
                                    accept="image/*"
                                    class="form-control @error('image') is-invalid @enderror">

                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                                <img src=""
                                    id="output"
                                    class="payment-preview"
                                    alt="Payment Screenshot Preview">

                                <small class="mt-2 text-muted d-block">
                                    Please upload a clear screenshot of your payment.
                                </small>

                            </div>

                        </div>

                        <hr class="my-4">

                        <!-- ORDER SUMMARY -->
                        <h5 class="mb-3 fw-bold">
                            <i class="fa-solid fa-cart-shopping me-2 text-warning"></i>
                            Order Summary
                        </h5>

                        <div class="payment-summary">

                            <div class="mb-3 d-flex justify-content-between">
                                <span class="text-muted">Order Code</span>
                                <strong>{{ $order->order_code }}</strong>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Total Amount</span>
                                <strong class="fs-5">
                                    {{ number_format($order->total_price) }} MMK
                                </strong>
                            </div>

                        </div>

                        <input type="hidden" name="orderCode" value="{{ $order->order_code }}">
                        <input type="hidden" name="totalAmount" value="{{ $order->total_price }}">

                        <div class="mt-4">
                            <button type="submit" class="btn btn-payment w-100">
                                <i class="fa-solid fa-check-circle me-2"></i>
                                Confirm Payment & Place Order
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@section('script')

<script>
    // Payment screenshot preview
    document.getElementById('paymentImage').addEventListener('change', function(event) {

        const file = event.target.files[0];
        const output = document.getElementById('output');

        if (file) {
            const reader = new FileReader();

            reader.onload = function() {
                output.src = reader.result;
                output.style.display = 'block';
            };

            reader.readAsDataURL(file);
        } else {
            output.src = '';
            output.style.display = 'none';
        }
    });
</script>

@if (Session::has('success'))
    <script>
        Swal.fire({
            title: "Success",
            html: "Order created successfully...",
            timer: 2000,
            timerProgressBar: true,
            icon: "success",
            showConfirmButton: false
        });
    </script>
@endif

@endsection
