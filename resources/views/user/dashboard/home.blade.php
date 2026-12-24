@extends('user.layout.master');

@section('content')
    <section class="hero"
        style="
        background-image:
            linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
            url('{{ asset('defult images/homebg.jpg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;">

        <div class="container text-center text-white">
            <h1>Fresh & Delicious Pizza</h1>
            <p>Hot pizzas delivered right to your doorstep.</p>

            <a href="{{ route('user#menu') }}" class="btn order-btn">
                Start Ordering
            </a>
        </div>
    </section>

    <!-- Popular Pizza -->
    <section class="py-5">
        <div class="container">
            <h2 class="mb-5 text-center">Popular Pizzas</h2>

            <div class="row g-4">

                @foreach ($recentSpecials as $item)
                    <div class="col-md-4">
                        <a href="{{ route('user#productDetail', $item->id) }}" class="text-decoration-none">
                            <div class="card pizza-card">
                                <img src="{{ asset('product_img/' . $item->image) }}" alt="">
                                <div class="card-body">
                                    <h4>{{ $item->name }}</h4>
                                    <p>{{ $item->price }} Kyat</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <!-- SPECIAL OFFER -->

    <section class="py-5">

        <div class="container">

            <div class="p-5 text-center offer">

                <h2>
                    🔥 Today's Special
                </h2>

                <p class="lead">
                    Buy Any 2 Large Pizzas
                    And 10% Off
                </p>

                <a href="{{ route('user#menu') }}" class="btn btn-light">
                    Order Now
                </a>

            </div>

        </div>

    </section>

    <!-- Stats -->
    <section class="py-5 stats">
        <div class="container">
            <div class="text-center row">

                <div class="col-md-4">
                    <h2 class="counter" data-target="1200">0</h2>
                    <p>Happy Customers</p>
                </div>

                <div class="col-md-4">
                    <h2 class="counter" data-target="{{ $recipe->count() }}">0</h2>
                    <p>Pizza Recipes</p>
                </div>

                <div class="col-md-4">
                    <h2 class="counter" data-target="15">0</h2>
                    <p>Branches</p>
                </div>

            </div>
        </div>
    </section>
@endsection
