@extends('admin.layout.master')

@section('page-title')
    Product List
@endsection

@section('content')
    <div class="product-list-container">

        <!-- PRODUCT HEADER -->
        <div class="product-header">

            <div>
                <p class="page-subheading ms-3">
                    Manage all products from one place
                </p>
            </div>

            <div class="product-header-actions">

                {{-- SEARCH BAR --}}
                <form action="{{ route('admin#productList') }}" method="GET" class="product-search-form">

                    <div class="product-search-wrapper">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input type="text" name="searchKey" value="{{ request('searchKey') }}"
                            placeholder="Search products...">

                        <button type="submit">
                            Search
                        </button>

                    </div>

                </form>

                {{-- ADD PRODUCT --}}
                <a href="{{ route('admin#createPage') }}" class="btn order-btn">
                    <i class="fa-solid fa-square-plus me-2"></i>
                    Add Product
                </a>

            </div>

        </div>


        <!-- PRODUCT TABLE CARD -->
        <div class="table-card">

            <div class="product-table-scroll">

                <table class="table align-middle product-table">

                    <thead>

                        <tr>

                            <th width="100">
                                ID
                            </th>

                            <th width="180">
                                Image
                            </th>

                            <th>
                                Name
                            </th>

                            <th width="200">
                                Created
                            </th>

                            <th width="180" class="text-center">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $item)
                            <tr id="product-row-{{ $item->id }}">

                                <!-- PRODUCT ID -->
                                <td>

                                    <span class="product-id">

                                        #{{ $item->id }}

                                    </span>

                                </td>


                                <!-- PRODUCT IMAGE -->
                                <td>

                                    <img src="{{ asset('product_img/' . $item->image) }}" class="product-image"
                                        alt="{{ $item->name }}">

                                </td>


                                <!-- PRODUCT NAME -->
                                <td>

                                    <div class="product-name">

                                        {{ $item->name }}

                                    </div>

                                </td>


                                <!-- CREATED DATE -->
                                <td>

                                    {{ $item->created_at->format('d M Y') }}

                                </td>


                                <!-- ACTION BUTTONS -->
                                <td>

                                    <div class="action-group">

                                        <a href="{{ route('admin#productEdit', $item->id) }}" class="action-btn edit-btn"
                                            aria-label="Edit {{ $item->name }}">

                                            <i class="fa-solid fa-pen"></i>

                                        </a>

                                        <button type="button" class="action-btn delete-btn btn-delete"
                                            data-id="{{ $item->id }}" aria-label="Delete {{ $item->name }}">

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5">

                                    <div class="empty-state">

                                        <i class="fa-solid fa-pizza-slice"></i>

                                        <h5>
                                            No Products Found
                                        </h5>

                                        <p>
                                            Create your first product.
                                        </p>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
            <div class="pagination-box">

                {{ $products->links() }}

            </div>

        </div>

    </div>
@endsection


@section('script')
    <script>
        $(document).on('click', '.product-list-container .btn-delete', function() {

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

                            $('#product-row-' + productId)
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
    </script>
@endsection
