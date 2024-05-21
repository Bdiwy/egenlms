@extends('management.layouts.app')
@section('title', __('dashboard.' . $resource['title']))


@php
    $counter = 1;
@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('payment-methods')
@section('content')

    <div class="layout-px-spacing">
        <div class="middle-content container-xxl p-0">

            <div class="page-meta">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-style2 mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Payment list</li>
                    </ol>
                </nav>

            </div>


            <!-- /BREADCRUMB -->

            <div class="row layout-top-spacing mt-4">
                <div class="col-xl-12 col-lg-12 col-sm-12  ">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-6 h5">{{ $titleOfTable }}</div>
                                        <div class="col-6 text-end">
                                            <a href="{{ url('management/payments/create') }}" type="button"
                                               class="my-2 btn btn-primary">
                                                <i class="bx bx-plus"></i> Add Payment
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th scope="col" width="5%"> #</th>
                                        <th class="text-center" scope="col">name</th>
                                        <th class="text-center" scope="col">Type</th>
                                        <th class="text-center" scope="col">Number Of Family</th>
                                        <th class="text-center" scope="col">Key 1</th>
                                        <th class="text-center" scope="col">Key 2</th>
                                        <th class="text-center" scope="col">Settings</th>
                                    </tr>
                                    <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $counter++ }}</td>
                                            <td class="text-center">{{ $item->name }} </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">
                                                    @if($item->payment_method == 1)
                                                        Paypal
                                                    @elseif ($item->payment_method == 2)
                                                        Stripe
                                                    @elseif ($item->payment_method == 3)
                                                        Custom
                                                    @else
                                                        Unknown
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="text-center">{{ $item->payment_mode->count() }} </td>
                                            <td class="text-center">{{ Str::limit($item->key1, 20) }}</td>
                                            <td class="text-center">{{ Str::limit($item->key2, 20) }}</td>
                                            <td class="text-center" colspan="2">

                                                <div class="btn-group">
                                                    <button type="button"
                                                            class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end" style="">

                                                        <li>
                                                            <a href="{{ route($resource['route'] . '.edit', $item->id) }}"
                                                               class="dropdown-item">
                                                                Edit
                                                            </a>
                                                        </li>
                                                        @permission('delete-payment-methods')
                                                        <li>
                                                            <form
                                                                action="{{ route($resource['route'] . '.destroy', $item->id) }}"
                                                                style="" class="deletForm" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <a href="javascript:" class="dropdown-item deleteStud">
                                                                    Delete
                                                                </a>
                                                            </form>
                                                        </li>
                                                        @endpermission
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="pagination-no_spacing mt-4">
                                {!! $data->links() !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@endpermission


@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>



    <script>
        // const button = document.getElementById('kt_docs_sweetalert_html');
        $('.deleteStud').on('click', function (e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Delete</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    </script>
@endsection
