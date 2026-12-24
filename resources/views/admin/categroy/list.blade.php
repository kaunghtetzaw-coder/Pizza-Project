@extends('admin.layout.master')

@section('page-title')
    Category Page
@endsection

@section('content')

<div class="category-container">

    <p class="category-subtitle">
        Add a new pizza category
    </p>

    <div class="row g-4">

        <!-- LEFT -->

        <div class="col-lg-4">

            <div class="category-card">

                <h2 class="card-heading">
                    Create Category
                </h2>

                <form action="{{ route('admin#categoryCreate') }}" method="POST">

                    @csrf


                    <input
                        type="text"
                        name="categoryName"
                        value="{{ old('categoryName') }}"
                        class="form-control @error('categoryName') is-invalid @enderror"
                        placeholder="Enter Category Name..." required>

                    @error('categoryName')
                        <small class="invalid-feedback">
                            {{ $message }}
                        </small>
                    @enderror

                    <div class="category-btn-group">

                        <button type="submit" class="btn btn-create">
                            Create Category
                        </button>

                        <button type="reset"
                                class="btn btn-reset">
                            Reset
                        </button>

                    </div>

                </form>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="col-lg-8">

            <div class="category-card">

                <form action="{{ route('admin#categoryList') }}" method="GET">

                    <div class="input-group category-search">

                        <input
                            type="text"
                            class="form-control"
                            name="searchKey"
                            value="{{ request('searchKey') }}"
                            placeholder="Search category...">

                        <button class="btn btn-search"
                                type="submit">

                            <i class="fa-solid fa-magnifying-glass"></i>

                        </button>

                    </div>

                </form>

                <div class="table-responsive">

                    <table class="table category-table">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Created Date</th>
                                <th width="140">
                                    Action
                                </th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($categoryData as $item)

                                <tr id="category-row-{{ $item->id }}">

                                    <td>{{ $item->id }}</td>

                                    <td>{{ $item->name }}</td>

                                    <td>
                                        {{ $item->created_at->format('d/F/Y') }}
                                    </td>

                                    <td>

                                        <div class="action-buttons">

                                            <a href="{{ route('admin#categoryEdit',$item->id) }}"
                                               class="btn-edit">

                                                <i class="fa-solid fa-pen-to-square"></i>

                                            </a>

                                            <button
                                                class="btn-delete"
                                                type="button"
                                                data-id="{{ $item->id }}">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4"
                                        class="py-5 text-center text-danger">

                                        No Category Found

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="pagination-box">

                    {{ $categoryData->links() }}

                </div>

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

                            $('#category-row-' + categoryId)
                                .fadeOut(300, function() {
                                    $(this).remove();
                                });

                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted',
                                text: res.message,
                                timer: 1000,
                                showConfirmButton: false
                            });

                        }

                    });

                }

            });

        });
    </script>
@endsection
