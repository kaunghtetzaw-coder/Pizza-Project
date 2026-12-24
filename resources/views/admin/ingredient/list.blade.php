@extends('admin.layout.master')

@section('page-title')
    Ingredient Management
@endsection

@section('content')

<div class="ingredient-page">


    <div class="ingredient-page-header">
        <div>
            <p>Manage the ingredients used in your pizzas.</p>
        </div>

        <div class="ingredient-count">
            <i class="fa-solid fa-carrot"></i>
            <span>{{ $ingredients->total() }} Ingredients</span>
        </div>

    </div>

    <div class="row g-4 align-items-start">

        <div class="col-12 col-xl-4">

            <div class="ingredient-card ingredient-form-card">

                <div class="ingredient-card-heading">

                    <div class="ingredient-heading-icon">
                        <i class="fa-solid fa-circle-plus"></i>
                    </div>

                    <div>
                        <h4>Add Ingredient</h4>
                        <p>Create a new ingredient</p>
                    </div>

                </div>

                <form action="{{ route('admin#ingredientCreate') }}" method="POST">
                    @csrf
                    <div class="mb-4">

                        <label for="ingredientName" class="form-label">
                            Ingredient Name
                        </label>

                        <input
                            type="text"
                            id="ingredientName"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="e.g. Mozzarella Cheese"
                            required>

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label" id="createIngredientCategoryLabel">
                            Categories
                        </label>

                        @php
                            $selectedCategories = (array) old('categories', []);
                        @endphp

                        <details class="ingredient-create-dropdown">

                            <summary
                                class="ingredient-create-dropdown-trigger"
                                aria-labelledby="createIngredientCategoryLabel">

                                <span>Select categories</span>

                                <i class="fa-solid fa-chevron-down"></i>

                            </summary>

                            <div class="ingredient-create-dropdown-menu">

                                @forelse ($categories as $category)

                                    <label class="ingredient-create-category-option">

                                        <input
                                            type="checkbox"
                                            name="categories[]"
                                            value="{{ $category->id }}"
                                            @checked(in_array($category->id, $selectedCategories))>

                                        <span>{{ $category->name }}</span>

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

                    <div class="mb-4">

                        <label for="ingredientPrice" class="form-label">
                            Price
                        </label>

                        <div class="input-group ingredient-price-input">

                            <span class="input-group-text">
                                Kyat
                            </span>

                            <input
                                type="number"
                                id="ingredientPrice"
                                name="price"
                                step="500"
                                min="0"
                                value="{{ old('price') }}"
                                class="form-control @error('price') is-invalid @enderror"
                                placeholder="0"
                                required>

                            @error('price')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="ingredient-form-actions">

                        <button type="submit"
                                class="btn ingredient-create-btn">

                            <i class="fa-solid fa-plus me-2"></i>
                            Add Ingredient

                        </button>

                        <button type="reset"
                                class="btn ingredient-reset-btn">

                            Reset

                        </button>

                    </div>

                </form>

            </div>

        </div>


        <div class="col-12 col-xl-8">
            <div class="ingredient-card ingredient-list-card">
                <div class="ingredient-list-header">
                    <div>
                        <h4>All Ingredients</h4>
                        <p>View and manage existing ingredients</p>
                    </div>

                </div>

                <form action="{{ route('admin#ingredientList') }}"
                      method="GET"
                      class="ingredient-search-form">

                    <div class="input-group ingredient-search">

                        <input
                            type="text"
                            class="form-control"
                            name="searchKey"
                            value="{{ request('searchKey') }}"
                            placeholder="Search ingredients..."
                            aria-label="Search ingredients">

                        <button
                            type="submit"
                            class="btn ingredient-search-btn"
                            aria-label="Search">

                            <i class="fa-solid fa-magnifying-glass"></i>

                        </button>
                    </div>
                </form>

                <div class="ingredient-table-wrapper">

                    <table class="table align-middle ingredient-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ingredient Name</th>
                                <th>Price</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($ingredients as $item)

                                <tr id="ingredient-row-{{ $item->id }}">

                                    <td>
                                        <span class="ingredient-id">
                                            #{{ $item->id }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="ingredient-name">
                                            {{ $item->name }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="ingredient-price">
                                            {{ number_format($item->price, 2) }} Kyat
                                        </span>
                                    </td>

                                    <td class="ingredient-date">
                                        {{ $item->created_at->format('d M Y') }}
                                    </td>

                                    <td>

                                        <div class="ingredient-actions">

                                            <a href="{{ route('admin#ingredientEdit', $item->id) }}"
                                               class="ingredient-edit-btn"
                                               aria-label="Edit {{ $item->name }}">

                                                <i class="fa-solid fa-pen"></i>

                                            </a>

                                            <button
                                                type="button"
                                                class="ingredient-delete-btn"
                                                data-id="{{ $item->id }}"
                                                aria-label="Delete {{ $item->name }}">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5">

                                        <div class="ingredient-empty">

                                            <i class="fa-solid fa-box-open"></i>

                                            <h5>No Ingredients Found</h5>

                                            <p>
                                                Add your first ingredient to get started.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="ingredient-pagination">
                    {{ $ingredients->withQueryString()->links() }}
                </div>

            </div>

        </div>

    </div>

</div>

@endsection


@section('script')

<script>
$(document).on('click', '.ingredient-page .ingredient-delete-btn', function() {

    const button = $(this);
    const ingredientId = button.data('id');

    Swal.fire({

        title: 'Delete Ingredient?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff6b00',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete',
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

                success: function(res) {

                    $('#ingredient-row-' + ingredientId)
                        .fadeOut(300, function() {
                            $(this).remove();
                        });

                    Swal.fire({
                        icon: 'success',
                        title: 'Ingredient Deleted',
                        text: res.message || 'Ingredient deleted successfully.',
                        timer: 1300,
                        showConfirmButton: false
                    });

                },

                error: function() {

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
