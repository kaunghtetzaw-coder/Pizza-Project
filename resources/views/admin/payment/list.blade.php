@extends('admin.layout.master')

@section('page-title')
    Payment Methods
@endsection

@section('content')
    <div class="container-fluid payment-page py-4">

        {{-- PAGE HEADER --}}
        <div class="payment-header">
            <div>
                <h3>Payment Methods</h3>
                <p>Manage your available payment accounts.</p>
            </div>
        </div>

        <div class="row g-4">

            {{-- CREATE PAYMENT FORM --}}
            <div class="col-lg-4 col-md-5">

                <div class="payment-card">

                    <div class="payment-card-header">
                        <i class="fa-solid fa-circle-plus"></i>
                        <h5>Add Payment Account</h5>
                    </div>

                    <form action="{{ route('payment#create') }}" method="post">
                        @csrf

                        {{-- ACCOUNT NUMBER --}}
                        <div class="payment-form-group">
                            <label>Account Number</label>

                            <input type="text" inputmode="numeric" pattern="[0-9]+" name="accountNo" value="{{ old('accountNo') }}"
                                class="form-control @error('accountNo') is-invalid @enderror"
                                placeholder="Enter account number">

                            @error('accountNo')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- ACCOUNT NAME --}}
                        <div class="payment-form-group">
                            <label>Account Name</label>

                            <input type="text" name="accountName" value="{{ old('accountName') }}"
                                class="form-control @error('accountName') is-invalid @enderror"
                                placeholder="Enter account name">

                            @error('accountName')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- PAYMENT TYPE --}}
                        <div class="payment-form-group">
                            <label>Payment Method</label>

                            <select name="accountType" class="form-select @error('accountType') is-invalid @enderror">

                                <option value="">Choose Payment Method</option>

                                <option value="Kpay" {{ old('accountType') == 'Kpay' ? 'selected' : '' }}>
                                    Kpay
                                </option>

                                <option value="CB pay" {{ old('accountType') == 'CB pay' ? 'selected' : '' }}>
                                    CB Pay
                                </option>

                                <option value="AYA pay" {{ old('accountType') == 'AYA pay' ? 'selected' : '' }}>
                                    AYA Pay
                                </option>

                                <option value="WAVE" {{ old('accountType') == 'WAVE' ? 'selected' : '' }}>
                                    Wave
                                </option>

                            </select>

                            @error('accountType')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="payment-save-btn">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Save Payment Account
                        </button>

                    </form>

                </div>

            </div>


            {{-- PAYMENT LIST --}}
            <div class="col-lg-8 col-md-7">

                <div class="payment-card">

                    {{-- TABLE HEADER --}}
                    <div class="payment-list-header">

                        <div>
                            <h5>Registered Payment Accounts</h5>
                            <p>View and manage payment information.</p>
                        </div>

                        <form action="{{ route('payment#list') }}" method="get" class="payment-search-form">

                            <div class="input-group">
                                <input type="text" name="searchKey" value="{{ request('searchKey') }}"
                                    class="form-control" placeholder="Search payment...">

                                <button type="submit">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </div>

                        </form>

                    </div>

                    {{-- TABLE --}}
                    <div class="table-responsive">

                        <table class="table payment-table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>Account Number</th>
                                    <th>Account Name</th>
                                    <th>Payment Method</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($payments as $item)
                                    <tr id="payment-row-{{ $item->id }}">

                                        <td>
                                            <span class="payment-account-number">
                                                {{ $item->account_number }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $item->account_name }}
                                        </td>

                                        <td>
                                            <span class="payment-type">
                                                {{ $item->account_type }}
                                            </span>
                                        </td>

                                        <td class="text-center">

                                            <button type="button" class="payment-delete-btn" data-id="{{ $item->id }}"
                                                title="Delete Payment">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4">
                                            <div class="payment-empty-state">
                                                <i class="fa-solid fa-wallet"></i>
                                                <h6>No Payment Accounts Found</h6>
                                                <p>Add your first payment account.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- PAGINATION --}}
                    @if (method_exists($payments, 'links'))
                        <div class="payment-pagination">
                            {{ $payments->links() }}
                        </div>
                    @endif

                </div>

            </div>

        </div>

    </div>
@endsection


@section('script')
    <script>
        $(document).on('click', '.payment-delete-btn', function() {

            let paymentId = $(this).data('id');

            Swal.fire({

                title: 'Are you Certain?',
                text: "You won't be able to revert the deletion!",
                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#ff6b00',
                cancelButtonColor: '#d33',

                confirmButtonText: 'Yes, Delete Payment'

            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({

                        type: 'DELETE',

                        url: '/admin/payment/delete/' + paymentId,

                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },

                        success: function(res) {

                            $('#payment-row-' + paymentId)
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

                        error: function(xhr) {

                            Swal.fire({

                                icon: 'error',
                                title: 'Deletion Failed',
                                text: xhr.responseJSON?.message ||
                                    'Unable to delete payment account.'

                            });

                        }

                    });

                }

            });

        });
    </script>
@endsection
