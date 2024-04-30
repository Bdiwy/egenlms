@php use Carbon\Carbon; @endphp
@extends('management.layouts.app')
@php
    $list_counter = 1;

@endphp
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection
@section('content')
    <div class="col-12">

        <div class="page-meta">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-style2 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('management.home') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Monthly Invoice list</li>
                </ol>
            </nav>

        </div>
        <div class="mt-4 card">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="container">
                        <div class="row">
                            <div class="col-6 h5">{{ $titleOfTable }}</div>
                            <div class="mb-4 col-12">
                                <form action="" method="GET">
                                    <div class="d-flex col-4">
                                        <div class="input-group">
                                            <div class="input-group-text"> Date</div>
                                            <input type="date" name="date" value="{{ $today ?? now()->format('Y-m-d H:i') }}"
                                                   placeholder="MM/DD/YYYY"
                                                   class="basicFlatpickr form-control">
                                        </div>
                                        <button type="submit" class=" btn btn-label-primary ms-2">Search</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th scope="col" width="5%"> #</th>
                            <th class="" scope="col">Parent</th>
                            <th class="" scope="col">Status</th>
                        </tr>
                        <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                        </thead>
                        <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <td>{{ $list_counter++ }}</td>
                                <td><a href="{{ route('management.families.showy', $item->id) }}"
                                       title="View Parent Profile">{{$item->first_name . ' ' . $item->last_name }}</a>
                                </td>

                                <td>{!! $item->status !!}</td>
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
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

    <script>
        $('.basicFlatpickr').flatpickr({
            mode: 'range',
            defaultDate: {!! $flatpicker !!}
        })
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

        $('.restoreStud').on('click', function (e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Restore</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Restore!",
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

        $('.invoiceIDbtn').on('click', function () {
            var id = $(this).data('id');
            $('.invoiceID').val(id);
        })

        $('.reSendInvoiceNotifi').on('click', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            var token = $(this).data('token');
            Swal.fire({
                html: `Are you sure you want to <strong>Resend notification</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes !",
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: link + "/management/invoices-resend",
                        type: 'post',
                        data: {
                            id: id,
                            _token: token
                        },
                        beforeSend: function () {

                        },
                        success: function (data) {
                            if (data.status == '1') {
                                Swal.fire(
                                    'Successfully',
                                    data.msg,
                                    'success'
                                );
                            } else {
                                Swal.fire(
                                    'Error',
                                    data.msg,
                                    'error'
                                )
                            }
                        }
                    })
                }
            });

        });
    </script>
@endsection
