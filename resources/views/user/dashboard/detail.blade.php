@extends('user.layout.master')

@section('content')
    <div class="container py-5">

        {{-- BREADCRUMB --}}
        <div class="mb-4">
            <a href="{{ url('/menu') }}" class="text-decoration-none text-muted">
                Menu
            </a>
            <span class="mx-2">/</span>
            <span class="fw-semibold">{{ $product->name }}</span>
        </div>

        <div class="row g-5">

            {{-- PRODUCT IMAGE --}}
            <div class="col-lg-6">

                <div class="product-image-box">

                    <img src="{{ asset('product_img/' . $product->image) }}" alt="{{ $product->name }}"
                        class="img-fluid product-main-image">

                </div>

            </div>

            {{-- PRODUCT DETAILS --}}
            <div class="col-lg-6">

                <span class="product-category">
                    {{ $category->name }}
                </span>

                <h2 class="mt-2 product-title">
                    {{ $product->name }}
                </h2>

                {{-- RATING --}}

                {{-- RATING SECTION --}}
                <div class="mb-3 rating-section">

                    <div class="average-rating">
                        <span class="rating-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= floor($avgRating))
                                    <i class="fa-solid fa-star"></i>
                                @elseif ($i - $avgRating < 1)
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                @else
                                    <i class="fa-regular fa-star"></i>
                                @endif
                            @endfor
                        </span>

                        <span class="rating-number">
                            {{ number_format($avgRating, 1) }}/5
                        </span>
                    </div>

                    <button type="button" class="write-rating-btn" data-bs-toggle="modal" data-bs-target="#ratingModal">

                        Rate this product
                    </button>

                </div>

                {{-- RATING MODAL --}}
                <div class="modal fade" id="ratingModal" tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content rating-modal">

                            <div class="border-0 modal-header">

                                <h5 class="modal-title">Rate This Pizza</h5>

                                <button type="button" class="btn-close" data-bs-dismiss="modal">
                                </button>

                            </div>

                            <form action="{{ route('user#rating') }}" method="POST">

                                @csrf

                                <div class="text-center modal-body">
                                    <input type="hidden" name="userId" value="{{ auth()->user()->id }}">

                                    <input type="hidden" name="productId" value="{{ $product->id }}">

                                    <input type="hidden" name="rating" id="selectedRating" value="{{ $rating ?? 0 }}">

                                    <p class="text-muted">
                                        How would you rate this product?
                                    </p>

                                    <div class="rating-input">

                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star rating-select-star"
                                                data-rating="{{ $i }}">
                                            </i>
                                        @endfor

                                    </div>

                                    <p class="mt-3" id="ratingText">
                                        Select your rating
                                    </p>

                                </div>

                                <div class="border-0 modal-footer">

                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Cancel
                                    </button>

                                    <button type="submit" class="btn btn-warning">
                                        Submit Rating
                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>


                {{-- DESCRIPTION --}}
                <p class="product-description">
                    {{ $product->description }}
                </p>

                {{-- STOCK --}}
                <p class="stock-status">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    {{ $product->stock }} Available
                </p>

                <hr>

                {{-- ADD TO CART FORM --}}
                <form action="{{ route('user#addCart') }}" method="POST">

                    @csrf

                    <input type="hidden" name="userId" value="{{ Auth::user()->id }}">
                    <input type="hidden" name="productId" value="{{ $product->id }}">



                    {{-- SIZE SELECTION --}}
                    <div class="selection-section">

                        <h5 class="section-heading">Choose Your Size</h5>

                        <div class="size-options">

                            <label class="size-card">

                                <input type="radio" name="size" value="small" class="size-option"
                                    data-multiplier="0.90">

                                <span class="size-name">Small</span>
                                <small>10% Less</small>

                            </label>

                            <label class="size-card selected">

                                <input type="radio" name="size" value="medium" class="size-option" data-multiplier="1"
                                    checked>

                                <span class="size-name">Medium</span>
                                <small>Regular Price</small>

                            </label>

                            <label class="size-card">

                                <input type="radio" name="size" value="large" class="size-option"
                                    data-multiplier="1.15">

                                <span class="size-name">Large</span>
                                <small>15% More</small>

                            </label>

                        </div>

                    </div>

                    {{-- INGREDIENTS --}}
                    <div class="mt-4 selection-section">

                        <h5 class="section-heading">
                            Add Extra Ingredients
                        </h5>

                        <p class="text-muted small">
                            Select additional ingredients for your pizza.
                        </p>

                        <div class="ingredient-list">

                            @foreach ($ingredients as $ingredient)
                                <label class="ingredient-item">

                                    <div class="gap-2 d-flex align-items-center">

                                        <input type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}"
                                            class="ingredient-option" data-price="{{ $ingredient->price }}">

                                        <span>{{ $ingredient->name }}</span>

                                    </div>

                                    <span class="ingredient-price">
                                        +{{ number_format($ingredient->price) }} Ks
                                    </span>

                                </label>
                            @endforeach

                        </div>

                    </div>

                    {{-- QUANTITY --}}
                    <div class="mt-4 selection-section">

                        <h5 class="section-heading">Quantity</h5>

                        <div class="quantity-control">

                            <button type="button" id="minusBtn" class="quantity-btn">
                                <i class="fa-solid fa-minus"></i>
                            </button>

                            <input type="number" name="count" id="quantity" value="1" min="1"
                                max="99" readonly>

                            <button type="button" id="plusBtn" class="quantity-btn">
                                <i class="fa-solid fa-plus"></i>
                            </button>

                        </div>

                    </div>

                    {{-- PRICE SUMMARY --}}
                    <div class="mt-4 price-summary">

                        <div class="price-row">

                            <span>Price per pizza</span>

                            <span>
                                <strong id="unitPrice">10,000</strong> Ks
                            </span>

                        </div>

                        <div class="price-row">

                            <span>Quantity</span>

                            <span id="quantityDisplay">1</span>

                        </div>

                        <div class="price-divider"></div>

                        <div class="price-row total-row">

                            <input type="hidden" name="totalPrice" id="totalPriceInput">
                            <span>Total Price</span>

                            <span>
                                <strong id="subtotal">10,000</strong> Ks
                            </span>

                        </div>

                    </div>

                    {{-- ADD TO CART BUTTON --}}
                    <button type="submit" class="mt-4 add-cart-btn">

                        <i class="fa-solid fa-cart-shopping me-2"></i>
                        Add to Cart

                    </button>

                </form>

            </div>

        </div>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const basePrice = Number({{ $product->price }});

            // Get elements
            const sizeOptions = document.querySelectorAll('.size-option');
            const ingredientOptions = document.querySelectorAll('.ingredient-option');

            const quantityInput = document.getElementById('quantity');

            const unitPriceDisplay = document.getElementById('unitPrice');
            const subtotalDisplay = document.getElementById('subtotal');
            const totalPriceInput = document.getElementById('totalPriceInput')
            const quantityDisplay = document.getElementById('quantityDisplay');

            const plusBtn = document.getElementById('plusBtn');
            const minusBtn = document.getElementById('minusBtn');

            function calculatePrice() {

                let multiplier = 1;
                sizeOptions.forEach(function(option) {

                    if (option.checked) {
                        multiplier = Number(option.dataset.multiplier);
                    }

                });
                let pizzaPrice = basePrice * multiplier;
                let ingredientTotal = 0;

                ingredientOptions.forEach(function(ingredient) {

                    if (ingredient.checked) {
                        ingredientTotal += Number(ingredient.dataset.price);
                    }

                });

                let unitPrice = pizzaPrice + ingredientTotal;

                let quantity = Number(quantityInput.value);

                let subtotal = unitPrice * quantity;

                totalPriceInput.value = subtotal;

                unitPriceDisplay.textContent = unitPrice.toLocaleString();
                subtotalDisplay.textContent = subtotal.toLocaleString();
                quantityDisplay.textContent = quantity;

                sizeOptions.forEach(function(option) {

                    option.closest('.size-card').classList.toggle(
                        'selected',
                        option.checked
                    );

                });

            }

            sizeOptions.forEach(function(option) {
                option.addEventListener('change', calculatePrice);
            });

            ingredientOptions.forEach(function(ingredient) {
                ingredient.addEventListener('change', calculatePrice);
            });
            plusBtn.addEventListener('click', function() {

                let quantity = Number(quantityInput.value);

                if (quantity < 99) {

                    quantityInput.value = quantity + 1;
                    calculatePrice();
                }
            });
            minusBtn.addEventListener('click', function() {

                let quantity = Number(quantityInput.value);

                if (quantity > 1) {
                    quantityInput.value = quantity - 1;
                    calculatePrice();
                }

            });

            calculatePrice();

        });
    </script>
@endsection
