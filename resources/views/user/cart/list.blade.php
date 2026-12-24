@extends('user.layout.master')

@section('content')

    <!-- CART PAGE START -->
    <div class="py-5 mt-1 container-fluid cart-page">

        <div class="container py-5">

            <div class="mb-4">
                <h2 class="fw-bold">Shopping Cart</h2>
                <p class="text-muted">
                    Review your selected pizzas before checkout.
                </p>
            </div>

            <div class="table-responsive">

                <table class="table align-middle" id="productTable">

                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Name</th>
                            <th scope="col">Size</th>
                            <th scope="col">Base Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Customized Total</th>
                            <th scope="col">Handle</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($cartItem as $item)
                            <tr class="cart-row" id="cart-row-{{ $item->id }}">

                                <!-- PRODUCT IMAGE -->
                                <th scope="row">

                                    <input type="hidden" class="userId" value="{{ Auth::id() }}">

                                    <input type="hidden" class="productId" value="{{ $item->product_id }}">

                                    <input type="hidden" class="cartId" value="{{ $item->id }}">

                                    <div class="d-flex align-items-center">

                                        <img src="{{ asset('product_img/' . $item->product->image) }}"
                                            class="rounded img-fluid cart-product-image" alt="{{ $item->product->name }}">

                                    </div>

                                </th>

                                <!-- PRODUCT NAME -->
                                <td>

                                    <p class="mb-1 fw-semibold">
                                        {{ $item->product->name }}
                                    </p>

                                    <!-- SELECTED INGREDIENTS -->
                                    @if ($item->ingredients->isNotEmpty())
                                        <small class="text-muted">

                                            @foreach ($item->ingredients as $ingredient)
                                                {{ $ingredient->name }}@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach

                                        </small>
                                    @endif

                                </td>

                                <!-- SIZE -->
                                <td>

                                    <span class="size-badge">
                                        {{ ucfirst($item->size ?? 'medium') }}
                                    </span>

                                </td>

                                <!-- BASE PRICE -->
                                <td>

                                    <p class="mb-0 price"
                                        data-unit-price="{{ $item->total_price / max(1, $item->quantity) }}">

                                        {{ number_format($item->product->price) }} mmk

                                    </p>

                                </td>

                                <!-- QUANTITY -->
                                <td>

                                    <div class="input-group quantity">

                                        <div class="input-group-btn">

                                            <button type="button"
                                                class="border btn btn-sm btn-minus rounded-circle bg-light">
                                                <i class="fa fa-minus"></i>
                                            </button>

                                        </div>

                                        <input type="text" class="text-center border-0 form-control qty form-control-sm"
                                            value="{{ $item->quantity }}" readonly>

                                        <div class="input-group-btn">

                                            <button type="button"
                                                class="border btn btn-sm btn-plus rounded-circle bg-light">
                                                <i class="fa fa-plus"></i>
                                            </button>

                                        </div>

                                    </div>

                                </td>

                                <!-- CUSTOMIZED TOTAL -->
                                <td>

                                    <p class="mb-0 total" data-total="{{ $item->total_price }}">
                                        {{ number_format($item->total_price) }} mmk
                                    </p>

                                </td>

                                <!-- DELETE BUTTON -->
                                <td>

                                    <button type="button" class="border btn btn-md rounded-circle bg-light btn-delete"
                                        data-id="{{ $item->id }}"
                                        aria-label="Remove {{ $item->product->name }} from cart">
                                        <i class="fa fa-times text-danger"></i>
                                    </button>

                                </td>

                            </tr>

                            @empty

                                <tr id="emptyCartRow">

                                    <td colspan="7" class="py-5 text-center text-danger">
                                        There is no Data!!
                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- CART SUMMARY -->
                @if ($cartItem->isNotEmpty())
                    <div class="row g-4 justify-content-end" id="cartSummarySection">

                        <div class="col-8"></div>

                        <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">

                            <div class="rounded bg-light cart-summary">

                                <div class="p-4">

                                    <h2 class="mb-4">
                                        Cart
                                        <span class="fw-normal">Total</span>
                                    </h2>

                                    <!-- SUBTOTAL -->
                                    <div class="mb-4 d-flex justify-content-between">

                                        <h5 class="mb-0">Subtotal:</h5>

                                        <p class="mb-0" id="subtotal">
                                            {{ number_format($cartItem->sum('total_price')) }} mmk
                                        </p>

                                    </div>

                                    <!-- DELIVERY -->
                                    <div class="d-flex justify-content-between">

                                        <h5 class="mb-0">Delivery</h5>

                                        <p class="mb-0">
                                            5,000 mmk
                                        </p>

                                    </div>

                                </div>

                                <!-- GRAND TOTAL -->
                                <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">

                                    <h5 class="mb-0 ps-4">Total</h5>

                                    <p class="mb-0 pe-4" id="finalTotal" name="finalTotal">
                                        {{ number_format($cartItem->sum('total_price') + 5000) }} mmk
                                    </p>

                                </div>

                                <!-- CHECKOUT BUTTON -->
                                <form action="{{ route('user#checkOut') }}" method="post">
                                    @csrf
                                    <button id="btn-checkout"
                                        class="px-4 py-3 mb-4 btn border-secondary rounded-pill text-primary text-uppercase ms-4"
                                        type="submit">
                                        Proceed Checkout
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>
                @endif

            </div>

        </div>
        <!-- CART PAGE END -->

    @endsection


    @section('script')
        <script>
            $(document).ready(function() {

                // CONSTANTS


                const deliveryFee = 5000;
                const maxQuantity = 99;
                const csrfToken = @json(csrf_token());

                // FORMAT PRICE

                function formatPrice(price) {

                    return Math.round(price).toLocaleString() + " mmk";

                }

                // GET UNIT PRICE

                function getUnitPrice(row) {

                    let price = Number(
                        row.find(".price").attr("data-unit-price")
                    );

                    return Number.isFinite(price) && price >= 0 ?
                        price :
                        0;

                }
                // GET ROW TOTAL

                function getRowTotal(row) {

                    let total = Number(
                        row.find(".total").attr("data-total")
                    );

                    return Number.isFinite(total) && total >= 0 ?
                        total :
                        0;

                }

                // CART TOTAL CALCULATION

                function priceCalculation() {

                    let subtotal = 0;

                    $("#productTable tbody tr.cart-row").each(function() {

                        let row = $(this);

                        subtotal += getRowTotal(row);

                    });

                    let finalTotal = subtotal + deliveryFee;

                    $("#subtotal").text(
                        formatPrice(subtotal)
                    );

                    $("#finalTotal").text(
                        formatPrice(finalTotal)
                    );

                }


                // Initial calculation
                priceCalculation();

                // QUANTITY PLUS / MINUS

                $(document).on("click", ".btn-plus, .btn-minus", function(e) {

                    e.preventDefault();

                    let button = $(this);

                    let row = button.closest("tr.cart-row");

                    let cartItemId = row.find(".cartId").val();

                    let quantityInput = row.find(".qty");

                    let currentQuantity = Number(quantityInput.val());

                    let newQuantity = currentQuantity;

                    // Increase quantity
                    if (button.hasClass("btn-plus")) {

                        if (currentQuantity < maxQuantity) {
                            newQuantity++;
                        }

                    }

                    // Decrease quantity
                    else if (button.hasClass("btn-minus")) {

                        if (currentQuantity > 1) {
                            newQuantity--;
                        }

                    }

                    // No change
                    if (newQuantity === currentQuantity) {
                        return;
                    }

                    // Prevent multiple clicks while updating
                    button.prop("disabled", true);

                    // Send quantity to Laravel
                    $.ajax({

                        type: "POST",

                        url: "{{ route('user#updateCartQuantity') }}",

                        data: {
                            cartItemId: cartItemId,
                            quantity: newQuantity,
                            _token: csrfToken
                        },

                        dataType: "json",

                        success: function(res) {

                            if (res.status == 200) {

                                // Update quantity
                                quantityInput.val(res.quantity);

                                // Update customized total
                                row.find(".total")
                                    .attr("data-total", res.total_price)
                                    .text(formatPrice(res.total_price));

                                // Recalculate cart subtotal and grand total
                                priceCalculation();

                            }

                        },

                        error: function(xhr) {

                            Swal.fire({
                                icon: "error",
                                title: "Update Failed",
                                text: xhr.responseJSON?.message ||
                                    "Unable to update quantity."
                            });

                        },

                        complete: function() {

                            button.prop("disabled", false);

                        }

                    });

                });


                // DELETE CART ITEM WITH SWEETALERT2

                $(document).on("click", ".btn-delete", function(e) {

                    e.stopPropagation();

                    let button = $(this);

                    let cartItemId = button.data("id");

                    let cartRow = $("#cart-row-" + cartItemId);


                    Swal.fire({

                        title: "Are you sure?",

                        text: "Do you want to remove this pizza from your cart?",

                        icon: "warning",

                        showCancelButton: true,

                        confirmButtonColor: "#3085d6",

                        cancelButtonColor: "#d33",

                        confirmButtonText: "Yes, Remove Pizza",

                        cancelButtonText: "Cancel"

                    }).then((result) => {

                        if (result.isConfirmed) {

                            button.prop("disabled", true);

                            $.ajax({

                                type: "DELETE",

                                url: "{{ url('/user/cart/delete') }}/" + cartItemId,

                                headers: {
                                    "X-CSRF-TOKEN": csrfToken
                                },

                                dataType: "json",

                                success: function(res) {

                                    if (res.status == 200) {

                                        // Remove the deleted row
                                        cartRow.fadeOut(300, function() {

                                            $(this).remove();

                                            // Recalculate totals
                                            priceCalculation();

                                            // Count remaining cart rows
                                            let remainingItems =
                                                $("#productTable tbody tr.cart-row")
                                                .length;

                                            // Update navbar count
                                            $("#cartCount").text(remainingItems);

                                            // Handle empty cart
                                            if (remainingItems === 0) {

                                                $("#cartSummarySection").hide();

                                                $("#productTable tbody").html(`
                                        <tr id="emptyCartRow">
                                            <td colspan="7"
                                                class="py-5 text-center text-danger">
                                                There is no Data!!
                                            </td>
                                        </tr>
                                    `);

                                            }

                                        });


                                        // Success notification
                                        Swal.fire({

                                            icon: "success",

                                            title: "Removed!",

                                            text: res.message ||
                                                "Pizza removed from cart.",

                                            timer: 1200,

                                            showConfirmButton: false

                                        });

                                    } else {

                                        button.prop("disabled", false);

                                        Swal.fire({
                                            icon: "error",
                                            title: "Failed",
                                            text: res.message ||
                                                "Could not remove this item."
                                        });

                                    }

                                },

                                error: function(xhr) {

                                    button.prop("disabled", false);

                                    Swal.fire({

                                        icon: "error",

                                        title: "Something went wrong",

                                        text: xhr.responseJSON?.message ||
                                            "Unable to remove the pizza. Please try again."

                                    });

                                }

                            });

                        }

                    });

                });

            });
        </script>
    @endsection
