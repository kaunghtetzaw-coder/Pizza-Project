@extends('admin.layout.master')

@section('page-title')
    Edit Product
@endsection

@section('content')

<div class="edit-product-page">

    <!-- CANCEL BUTTON -->
    <div class="action-footer d-flex justify-content-end me-3">
        <a href="{{ route('admin#productList') }}" class="border btn btn-light">
            Cancel
        </a>
    </div>

    <!-- MAIN CONTENT CARD -->
    <div class="mt-3 content-card">

        <!-- UPDATE FORM -->
        <form action="{{ route('admin#productUpdate', $product->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row g-4">

                <!-- IMAGE PREVIEW -->
                <div class="col-12 col-md-4">

                    <div class="image-upload-card">

                        <div class="image-preview">
                            <img
                                src="{{ asset('product_img/' . $product->image) }}"
                                id="previewImage"
                                alt="Product Image">
                        </div>

                        <label class="upload-btn">

                            <input
                                type="hidden"
                                name="oldImage"
                                value="{{ $product->image }}">

                            <i class="fa-solid fa-camera me-2"></i>
                            Change Image

                            <input
                                type="file"
                                name="image"
                                hidden
                                accept="image/*">

                        </label>

                    </div>

                </div>


                <!-- PRODUCT INFORMATION -->
                <div class="col-12 col-md-8">

                    <!-- PRODUCT NAME -->
                    <div class="mb-4">

                        <label class="form-label">
                            Product Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $product->name) }}">

                    </div>


                    <!-- CATEGORY AND PRICE -->
                    <div class="row g-3">

                        <!-- CATEGORY -->
                        <div class="col-12 col-sm-6">

                            <label class="form-label">
                                Category
                            </label>

                            <select
                                class="form-select"
                                name="categoryId"
                                id="categoryId">

                                @foreach ($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        @selected(old('categoryId', $product->category_id) == $category->id)>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <!-- PRICE -->
                        <div class="col-12 col-sm-6">

                            <label class="form-label">
                                Price
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="price"
                                class="form-control"
                                value="{{ old('price', $product->price) }}">

                        </div>

                    </div>


                    <!-- INGREDIENT SECTION -->
                    @php
                        $selectedIngredients = (array) old(
                            'ingredients',
                            $product->ingredients->pluck('id')->all()
                        );
                    @endphp

                    <div class="mt-4 edit-ingredient-section">

                        <label class="edit-ingredient-label">
                            Ingredients
                            <i class="fa-solid fa-asterisk fa-2xs text-danger"></i>
                        </label>

                        <details class="edit-ingredient-dropdown">

                            <summary class="edit-ingredient-trigger">

                                <span>Select Ingredients</span>

                                <i class="fa-solid fa-chevron-down"></i>

                            </summary>

                            <div
                                class="edit-ingredient-menu"
                                id="editIngredientList">

                                @forelse ($ingredients as $ingredient)

                                    <label class="edit-ingredient-option">

                                        <input
                                            type="checkbox"
                                            name="ingredients[]"
                                            value="{{ $ingredient->id }}"
                                            @checked(in_array($ingredient->id, $selectedIngredients))>

                                        <span>{{ $ingredient->name }}</span>

                                    </label>

                                @empty

                                    <p class="edit-ingredient-empty">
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


                    <!-- DESCRIPTION -->
                    <div class="mt-4">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            rows="6"
                            name="description"
                            class="form-control">{{ old('description', $product->description) }}</textarea>

                    </div>

                </div>

            </div>


            <hr>


            <!-- UPDATE BUTTON -->
            <button type="submit" class="btn order-btn">

                <i class="fa-solid fa-floppy-disk me-2"></i>
                Update Product

            </button>

        </form>

    </div>


    <!-- DANGER ZONE -->
    <div class="danger-card">

        <div>

            <h5>
                Danger Zone
            </h5>

            <p>
                Permanently delete this product.
                This action cannot be undone.
            </p>

        </div>

        <button
            type="button"
            class="btn btn-danger btn-delete"
            data-id="{{ $product->id }}">

            <i class="fa-solid fa-trash me-2"></i>
            Delete Product

        </button>

    </div>

</div>

@endsection


@section('script')

<script>

    // DELETE PRODUCT
    $(document).on('click', '.edit-product-page .btn-delete', function() {

        let productId = $(this).data('id');

        Swal.fire({

            title: 'Are you Certain?',
            text: "You won't be able to revert the deletion!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete Product'

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    type: 'DELETE',

                    url: '/admin/product/delete/' + productId,

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },

                    success: function(res) {

                        Swal.fire({

                            icon: 'success',
                            title: 'Deleted',
                            text: res.message,
                            timer: 1000,
                            showConfirmButton: false

                        }).then(() => {

                            window.location.href =
                                "{{ route('admin#productList') }}";

                        });

                    },

                    error: function() {

                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: 'Unable to delete product.'
                        });

                    }

                });

            }

        });

    });


    // LOAD INGREDIENTS WHEN CATEGORY CHANGES
    $(document).on('change', '#categoryId', function() {

        let categoryId = $(this).val();
        let ingredientList = $('#editIngredientList');

        ingredientList.html(`
            <p class="edit-ingredient-loading">
                Loading ingredients...
            </p>
        `);

        if (!categoryId) {

            ingredientList.html(`
                <p class="edit-ingredient-empty">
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

                ingredientList.empty();

                if (res.ingredients && res.ingredients.length > 0) {

                    $.each(res.ingredients, function(index, ingredient) {

                        let option = $('<label>', {
                            class: 'edit-ingredient-option'
                        });

                        let checkbox = $('<input>', {
                            type: 'checkbox',
                            name: 'ingredients[]',
                            value: ingredient.id
                        });

                        let name = $('<span>').text(ingredient.name);

                        option.append(checkbox, name);

                        ingredientList.append(option);

                    });

                } else {

                    ingredientList.html(`
                        <p class="edit-ingredient-empty">
                            No ingredients available for this category.
                        </p>
                    `);

                }

            },

            error: function(xhr) {

                console.log('Ingredient AJAX error:', xhr.responseText);

                ingredientList.html(`
                    <p class="edit-ingredient-error">
                        Unable to load ingredients.
                    </p>
                `);

            }

        });

    });

</script>

@endsection
