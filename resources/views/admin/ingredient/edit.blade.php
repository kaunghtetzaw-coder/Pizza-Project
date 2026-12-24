@extends('admin.layout.master')

@section('page-title')
    Edit Ingredient
@endsection

@section('content')


<div class="ingredient-edit-page">

    <!-- PAGE HEADER -->
    <div class="ingredient-edit-header">

        <div>
            <h4>Update Ingredient</h4>
            <p>Modify ingredient information and categories.</p>
        </div>

        <a href="{{ route('admin#ingredientList') }}"
           class="ingredient-back-btn">

            <i class="fa-solid fa-arrow-left"></i>
            Back to Ingredients

        </a>

    </div>


    <!-- MAIN EDIT CARD -->
    <div class="ingredient-edit-card">

        <!-- CARD HEADER -->
        <div class="ingredient-edit-card-header">

            <div class="ingredient-edit-icon">
                <i class="fa-solid fa-carrot"></i>
            </div>

            <div>
                <h4>Ingredient Details</h4>
                <p>Update the ingredient information below.</p>
            </div>

        </div>


        <!-- UPDATE FORM -->
        <form action="{{ route('admin#ingredientUpdate', $ingredient->id) }}"
              method="POST">

            @csrf

            <div class="row g-4">

                <!-- INGREDIENT NAME -->
                <div class="col-12">

                    <label for="editIngredientName" class="form-label">
                        Ingredient Name
                    </label>

                    <input
                        type="text"
                        id="editIngredientName"
                        name="name"
                        value="{{ old('name', $ingredient->name) }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Enter ingredient name"
                        required>

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- CATEGORY MULTI-SELECT -->
                <div class="col-12">

                    <label class="form-label" id="editIngredientCategoryLabel">
                        Categories
                    </label>

                    @php
                        $selectedCategories = old(
                            'categoryId',
                            $ingredient->categories->pluck('id')->all()
                        );

                        $selectedCategories = (array) $selectedCategories;
                    @endphp

                    <details class="ingredient-edit-dropdown">

                        <summary class="ingredient-edit-dropdown-trigger"
                                 aria-labelledby="editIngredientCategoryLabel">

                            <span>
                                Select categories
                            </span>

                            <i class="fa-solid fa-chevron-down"></i>

                        </summary>

                        <div class="ingredient-edit-dropdown-menu">

                            @forelse ($categories as $category)

                                <label class="ingredient-edit-category-option">

                                    <input
                                        type="checkbox"
                                        name="categories[]"
                                        value="{{ $category->id }}"
                                        @checked(in_array($category->id, $selectedCategories))>

                                    <span>
                                        {{ $category->name }}
                                    </span>

                                </label>

                            @empty

                                <p class="p-2 mb-0 text-muted">
                                    No categories available.
                                </p>

                            @endforelse

                        </div>

                    </details>

                    @error('categories')
                        <small class="mt-2 text-danger d-block">
                            {{ $message }}
                        </small>
                    @enderror

                    @error('categories.*')
                        <small class="mt-2 text-danger d-block">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                <!-- INGREDIENT PRICE -->
                <div class="col-12">

                    <label for="editIngredientPrice" class="form-label">
                        Price
                    </label>

                    <div class="input-group ingredient-edit-price">

                        <span class="input-group-text">
                            Kyat
                        </span>

                        <input
                            type="number"
                            id="editIngredientPrice"
                            name="price"
                            min="0"
                            step="1000"
                            value="{{ old('price', $ingredient->price) }}"
                            class="form-control @error('price') is-invalid @enderror"
                            required>

                        @error('price')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>


            <!-- FORM ACTIONS -->
            <div class="ingredient-edit-actions">

                <button type="submit"
                        class="btn ingredient-update-btn">

                    <i class="fa-solid fa-floppy-disk me-2"></i>
                    Update Ingredient

                </button>

                <a href="{{ route('admin#ingredientList') }}"
                   class="btn ingredient-cancel-btn">

                    Cancel

                </a>

            </div>

        </form>

    </div>


    <!-- DANGER ZONE -->
    <div class="ingredient-danger-card">

        <div class="ingredient-danger-info">

            <div class="ingredient-danger-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <div>
                <h5>Danger Zone</h5>

                <p>
                    Permanently delete this ingredient.
                    This action cannot be undone.
                </p>
            </div>

        </div>

        <button
            type="button"
            class="btn ingredient-delete-btn"
            data-id="{{ $ingredient->id }}">

            <i class="fa-solid fa-trash me-2"></i>
            Delete Ingredient

        </button>

    </div>

</div>

@endsection


@section('script')

<script>
$(document).on('click', '.ingredient-edit-page .ingredient-delete-btn', function () {

    const button = $(this);
    const ingredientId = button.data('id');

    Swal.fire({
        title: 'Delete Ingredient?',
        text: "You won't be able to revert this action!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete Ingredient',
        cancelButtonText: 'Cancel'

    }).then((result) => {

        if (result.isConfirmed) {

            button.prop('disabled', true);

            $.ajax({

                type: 'DELETE',

                url: "{{ route('admin#ingredientDelete', ':id') }}"
                    .replace(':id', ingredientId),

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                success: function (res) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Ingredient Deleted',
                        text: res.message || 'Ingredient deleted successfully.',
                        timer: 1200,
                        showConfirmButton: false

                    }).then(() => {

                        window.location.href =
                            "{{ route('admin#ingredientList') }}";

                    });

                },

                error: function () {

                    button.prop('disabled', false);

                    Swal.fire({
                        icon: 'error',
                        title: 'Deletion Failed',
                        text: 'Unable to delete ingredient.'
                    });

                }

            });

        }

    });

});
</script>

@endsection
