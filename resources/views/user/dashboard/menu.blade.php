@extends('user.layout.master')

@section('content')
    <section class="pizza-menu-section">

        <div class="container">

            <!-- PAGE HEADING -->
            <div class="menu-heading">
                <span class="menu-subtitle">FRESHLY MADE FOR YOU</span>
                <h2>Explore Our Pizza Collection</h2>
                <p>Find your favourite pizza and enjoy every bite.</p>
            </div>

            <!-- FILTER AND SEARCH TOOLBAR -->
            <div class="menu-toolbar">

                <!-- CATEGORY FILTER -->
                <div class="category-filter">

                    <a href="{{ route('user#menu')  }}" class="category-pill {{ !request('categoryId') ? 'active' : '' }}">
                        All Pizzas
                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ url('/menu') }}?categoryId={{ $category->id }}{{ request('searchKey') ? '&searchKey=' . urlencode(request('searchKey')) : '' }}"
                            class="category-pill {{ request('categoryId') == $category->id ? 'active' : '' }}">

                            {{ $category->name }}

                        </a>
                    @endforeach

                </div>

                <!-- SEARCH BAR -->
                <form action="{{ route('user#menu') }}" method="GET" class="menu-search-form">

                    @if (request('categoryId'))
                        <input type="hidden" name="categoryId" value="{{ request('categoryId') }}">
                    @endif

                    <div class="menu-search-box">

                        <i class="fa-solid fa-magnifying-glass search-icon"></i>

                        <input type="text" name="searchKey" placeholder="Search your favourite pizza..."
                            value="{{ request('searchKey') }}">

                        @if (request('searchKey'))
                            <a href="{{ url('/menu') }}{{ request('categoryId') ? '?categoryId=' . request('categoryId') : '' }}"
                                class="clear-search">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        @endif

                        <button type="submit">
                            Search
                        </button>

                    </div>

                </form>

            </div>

            <!-- PRODUCT GRID -->
            <div class="row g-4 pizza-product-grid">

                @forelse ($products as $product)
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                        <div class="pizza-card">

                            <!-- PRODUCT IMAGE -->
                            <div class="pizza-image-wrapper">

                                <a href="{{route('user#productDetail',$product->id)}}" class="text-decoration-none">
                                    <img src="{{ asset('product_img/' . $product->image) }}" alt="{{ $product->name }}">
                                </a>

                                <span class="pizza-price">
                                    {{ number_format($product->price) }} Kyat
                                </span>

                            </div>

                            <!-- PRODUCT DETAILS -->
                            <div class="pizza-card-body">

                                <h4>{{ $product->name }}</h4>

                                <p>
                                    {{ $product->description }}
                                </p>

                                <div class="pizza-card-footer">

                                    <span class="pizza-card-price">
                                        {{ number_format($product->price) }} Ks
                                    </span>

                                    <a href="{{route('user#productDetail',$product->id)}}" type="button" class="pizza-add-btn">
                                        <i class="fa-solid fa-plus"></i>
                                        Add
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="menu-empty-state">

                            <i class="fa-solid fa-pizza-slice"></i>

                            <h4>No Pizzas Found</h4>

                            <p>
                                We couldn't find any pizzas matching your search.
                            </p>

                            <a href="{{ route('user#menu')  }}" class="reset-menu-btn">
                                View All Pizzas
                            </a>

                        </div>

                    </div>
                @endforelse

            </div>

            <!-- PAGINATION (if using paginate in controller) -->
            @if (method_exists($products, 'links'))
                <div class="menu-pagination">
                    {{ $products->links() }}
                </div>
            @endif

        </div>

    </section>


    <!-- SPECIAL OFFER -->
    <section class="pizza-offer-section">

        <div class="container">

            <div class="pizza-offer">

                <div>
                    <span class="offer-label">SPECIAL OFFER</span>

                    <h2>Today's Special</h2>

                    <p>
                        Buy Any 2 Large Pizzas And Get 10% Off
                    </p>
                </div>

                <a href="{{ route('user#menu') }}" class="offer-btn">
                    Order Now
                    <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>

            </div>

        </div>

    </section>
@endsection
