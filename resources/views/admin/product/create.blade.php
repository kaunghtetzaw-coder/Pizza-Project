@extends('admin.layout.master')

@section('page-title')
    Create Product
@endsection


@section('content')
    <div class="content-card product-create-card">

        <form action="{{ route('admin#createProduct') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="row product-form-row">

                {{-- Product Image --}}
                <div class="col-md-4">

                    <div class="image-upload-card">

                        <div class="image-preview" id="imagePreview">

                            <i class="fa-solid fa-pizza-slice"></i>

                        </div>

                        <label class="upload-btn">

                            <i class="fa-solid fa-cloud-arrow-up me-2"></i>

                            Choose Image

                            <i class="fa-solid fa-asterisk fa-2xs" style="color: white"></i>

                            <input type="file" name="image" id="productImage" accept="image/*"
                                class="@error('image') is-invalid @enderror" hidden>

                        </label>

                        @error('image')
                            <div class="mt-2 text-danger">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>


                {{-- Product Information --}}
                <div class="col-md-8">

                    {{-- Product Name --}}
                    <div class="mb-4 form-group">

                        <label class="form-label">

                            Product Name

                            <i class="fa-solid fa-asterisk fa-2xs" style="color: red"></i>

                        </label>

                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror" placeholder="Pepperoni Deluxe"
                            required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- CATEGORY AND INGREDIENTS --}}
                    <div class="row g-3 product-selection-row">

                        {{-- CATEGORY --}}
                        <div class="col-12 col-lg-6">

                            <label class="form-label">

                                Category

                                <i class="fa-solid fa-asterisk fa-2xs" style="color: red"></i>

                            </label>

                            <select name="categoryId" id="categoryId" class="form-select @error('categoryId') is-invalid @enderror"
                                required>

                                <option value="">
                                    Select Category

                                </option>

                                @foreach ($categories as $item)
                                    <option value="{{ $item->id }}" @selected($item->id == old('categoryId'))>

                                        {{ $item->name }}

                                    </option>
                                @endforeach

                            </select>

                            @error('categoryId')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- INGREDIENTS --}}
                        <div class="col-12 col-lg-6">

                            <label class="form-label" id="productIngredientLabel">

                                Ingredients

                                <i class="fa-solid fa-asterisk fa-2xs" style="color: red"></i>

                            </label>

                            @php
                                $selectedIngredients = (array) old('ingredients', []);
                            @endphp

                            <details class="product-ingredient-dropdown">

                                <summary class="product-ingredient-trigger" aria-labelledby="productIngredientLabel">

                                    <span>Select Ingredients</span>

                                    <i class="fa-solid fa-chevron-down"></i>

                                </summary>

                                <div class="product-ingredient-menu" id="ingredientList">

                                    @forelse ($ingredients as $ingredient)
                                        <label class="product-ingredient-option">

                                            <input type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}"
                                                @checked(in_array($ingredient->id, $selectedIngredients))>

                                            <span>
                                                {{ $ingredient->name }}
                                            </span>

                                        </label>

                                    @empty

                                        <p class="p-2 mb-0 text-muted">
                                            No ingredients available.
                                        </p>
                                    @endforelse

                                </div>

                            </details>

                            @error('ingredients')
                                <small class="mt-2 text-danger d-block">
                                    {{ $message }}
                                </small>
                            @enderror

                            @error('ingredients.*')
                                <small class="mt-2 text-danger d-block">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                    </div>


                    {{-- PRICE --}}
                    <div class="mt-4 form-group">

                        <label class="form-label">

                            Price (kyat)

                            <i class="fa-solid fa-asterisk fa-2xs" style="color: red"></i>

                        </label>

                        <input type="number" step="1000" min="0" name="price" value="{{ old('price') }}"
                            class="form-control @error('price') is-invalid @enderror" placeholder="20000" required>

                        @error('price')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="mt-4 form-group">

                        <label class="form-label">

                            Description

                            <i class="fa-solid fa-asterisk fa-2xs" style="color: red"></i>

                        </label>

                        <textarea rows="6" name="description" class="form-control @error('description') is-invalid @enderror"
                            placeholder="Product description..." required>{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>


            {{-- Form Actions --}}
            <hr class="product-form-divider">

            <div class="form-actions">

                <button type="submit" class="btn order-btn">

                    <i class="fa-solid fa-floppy-disk me-2"></i>

                    Create Product

                </button>

                <a href="{{ route('admin#productList') }}" class="btn btn-light cancel-btn">

                    Cancel

                </a>

            </div>

        </form>

    </div>
@endsection

@section('script')
    <script>
        $(document).on('change', '#categoryId', function() {

            let categoryId = $(this).val();

            let ingredientList = $('#ingredientList');

            ingredientList.html('');

            // If category is not selected
            if (!categoryId) {

                ingredientList.html(`
            <p class="p-2 mb-0 text-muted">
                Please select a category first.
            </p>
        `);

                return;
            }

            $.ajax({

                type: 'GET',

                url: "{{ route('admin#getIngredients') }}",

                data: {
                    categoryId: categoryId
                },

                success: function(res) {

                    if (res.ingredients.length > 0) {

                        $.each(res.ingredients, function(index, ingredient) {

                            ingredientList.append(`

                        <label class="product-ingredient-option">

                            <input
                                type="checkbox"
                                name="ingredients[]"
                                value="${ingredient.id}"
                            >

                            <span>${$('<div>').text(ingredient.name).html()}</span>

                        </label>

                    `);

                        });

                    } else {

                        ingredientList.html(`
                    <p class="p-2 mb-0 text-muted">
                        No ingredients available.
                    </p>
                `);

                    }

                },

                error: function() {

                    ingredientList.html(`
                <p class="p-2 mb-0 text-danger">
                    Unable to load ingredients.
                </p>
            `);

                }

            });

        });
    </script>
@endsection
