@extends('admin.layout.master')

@section('page-title')
    Edit Category
@endsection

@section('content')
    <div class="category-container">

        <div class="edit-header">

            <div>
                <p class="category-subtitle">
                    Update or remove this category
                </p>
            </div>

            <a href="{{ route('admin#categoryList') }}" class="btn-back">

                <i class="fa-solid fa-arrow-left"></i>
                Back

            </a>

        </div>

        <div class="row g-2">

            <!-- EDIT CARD -->

            <div class="col-12">

                <div class="category-card">

                    <div class="mb-3 edit-card-header">

                        <div class="icon-circle">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>

                        <div>

                            <h3 class="mb-1">
                                Category Details
                            </h3>

                            <p class="mb-0 text-muted">
                                Modify the category name below
                            </p>

                        </div>

                    </div>

                    <form action="{{ route('admin#categoryUpadate', $category->id) }}" method="POST">

                        @csrf


                        <input type="text" name="categoryName" value="{{ old('categoryName', $category->name) }}"
                            class="form-control form-control-lg @error('categoryName') is-invalid @enderror">

                        @error('categoryName')
                            <small class="invalid-feedback">
                                {{ $message }}
                            </small>
                        @enderror

                        <button class="mt-4 btn btn-create">

                            Update Category

                        </button>

                    </form>

                </div>

            </div>

            <!-- DELETE CARD -->

            <!-- DELETE CARD -->

            <div class="col-12">

                <div class="danger-card">

                    <h4>
                        Danger Zone
                    </h4>

                    <p>
                        Permanently delete this category.
                        This action cannot be undone.
                    </p>

                    <button class="btn btn-danger-custom btn-delete" data-id="{{ $category->id }}">

                        <i class="fa-solid fa-trash"></i>
                        Delete Category

                    </button>

                </div>

            </div>

        </div>

    </div>
@endsection

@section('script')
    <script>
        $(document).on('click', '.btn-delete', function() {

            let categoryId = $(this).data('id');

            Swal.fire({
                title: 'Are you Certain?',
                text: "You won't be able to revert the deletion!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Delete Category'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({

                        type: 'DELETE',

                        url: '/admin/category/delete/' + categoryId,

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
                                    "{{ route('admin#categoryList') }}";

                            });

                        },

                        error: function() {

                            Swal.fire({
                                icon: 'error',
                                title: 'Failed',
                                text: 'Unable to delete category.'
                            });

                        }

                    });

                }

            });

        });
    </script>
@endsection
