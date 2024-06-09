@extends('management.views.students.showtemplate')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('show-families-invoices')
@section('show_parent_content')
    <!-- Invoice table -->
    <div class="card">
        <div class="card-body">
            <h5>Billings & Invoices</h5>
            <div class="table-responsive mb-3">
                <table class="table datatable-invoice border-top">
                    <thead>
                    <tr>
                        <th>Biller Name</th>
                        <th>Serial</th>
                        <th>Amount</th>
                        <th>STATUS</th>
                        <th>ACtions</th>
                    </tr>
                    </thead>
                    <tbody>

                    @foreach ($total_invoice as $invoice)

                        <tr>
                            <td>{{ $data->first_name . ' ' . $data->last_name }}</td>
                            <td>
                                @if (!is_null($invoice->serial))
                                    {{ $invoice->serial }}
                                @else
                                    {{ $invoice->belong_to }}
                                @endif
                            </td>
                            @php
                                $counter = 0;
                                $totalPrice = $invoice->price * (1 - $invoice->discount) * (1 + $invoice->fees) + $invoice->additional;
                                foreach ($invoice->manual_invoices as $manual_invoice) {
                                    $counter += 1;
                                    $totalPrice += $manual_invoice->price * (1 - $manual_invoice->discount) * (1 + $manual_invoice->fees) + $manual_invoice->additional;
                                }
                            @endphp
                            <td>{{ $totalPrice }} {{ $invoice->currency }}</td>
                            <td>
                                {!! $invoice->status_value !!}
                                {{-- {!! $invoice->status == '1'
                                    ? '<span class="badge bg-success">Paid</span>'
                                    : '<span class="badge bg-danger">UnPaid</span>' !!} --}}
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button"
                                            class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        {{--
                            @permission('edit-invoice')
                            <li>
                                <a href="{{ route('management.invoices.edit', $invoice->id) }}"
                                    class="dropdown-item">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                    Edit
                                </a>
                            </li>
                            @endpermission --}}
                                        <a href="{{ route('management.invoices.show', $invoice->id) }}"
                                           class="dropdown-item">
                                            <i class="fa-regular fa-eye"></i> Show
                                        </a>

                                        <a href="#" data-bs-toggle="modal" data-bs-target="#copyLink"
                                           class="dropdown-item getcopy"
                                           data-serial="{{ base64_encode($invoice->serial) }}">
                                            <i class="fa-regular fa-copy"></i> Copy link
                                        </a>

                                        @if ($invoice->status != 1)
                                            <a href="{{ route('management.invoices.edit', $invoice->id) }}"
                                               class="dropdown-item">
                                                <i class="fa-regular fa-pen-to-square"></i> Edit
                                            </a>
                                            @permission('add-invoice')
                                            <li>
                                                <a href="javascript:;" data-id="{{ $invoice->id }}"
                                                   data-token="{{ csrf_token() }}"
                                                   class="dropdown-item reSendInvoiceNotifi">
                                                    <i class="fa-regular fa-paper-plane"></i>
                                                    Re-Send
                                                </a>
                                            </li>
                                            @endpermission


                                            @permission('paid-invoice')
                                            <li>
                                                <a href="javascript:;" data-id="{{ $invoice->id }}" data-price="{{ $invoice->price }}"
                                                   data-getway="{{ $invoice->gateway }}"
                                                   data-currancy="{{ $invoice->currency }}"
                                                   data-taxes="{{ $invoice->fees }}"
                                                   data-additional="{{ $invoice->additional }}"
                                                   @php
                                                       $counter = 0;
                                                       $totalPrice =
                                                           $invoice->price * (1 - $invoice->discount) * (1 + $invoice->fees) +
                                                           $invoice->additional;
                                                       foreach ($invoice->manual_invoices as $invoicess) {
                                                           $counter += 1;
                                                           $totalPrice +=
                                                               $invoicess->price *
                                                                   (1 - $invoicess->discount) *
                                                                   (1 + $invoicess->fees) +
                                                               $invoicess->additional;
                                                       }
                                                   @endphp
                                                   data-total="{{ $totalPrice }}"
                                                   class="dropdown-item invoiceIDbtn" data-bs-toggle="modal"
                                                   data-bs-target="#editUser">
                                                    <i class="fa-solid fa-check"></i>
                                                    Mark as Paid
                                                </a>
                                            </li>
                                            @endpermission
                                        @endif
                                        @permission('delete-invoice')
                                        <li>
                                            <a href="javascript:" class="dropdown-item">
                                                <form
                                                    action="{{ route('management.invoices.destroy', $invoice->id) }}"
                                                    style="" class="d-block deletForm" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <span class="d-block deleteInvoice">
                                                                            <i class="fa-regular fa-trash-can"></i> Delete
                                                                        </span>
                                                </form>
                                            </a>

{{--                                                <form--}}
{{--                                                    action="{{ route('management.invoices.destroy', $invoice->id) }}"--}}
{{--                                                    style="" class="d-block deletForm" method="POST">--}}
{{--                                                    @csrf--}}
{{--                                                    @method('DELETE')--}}
{{--                                                    <a href="javascript:" class="dropdown-item ">--}}
{{--                                                                            <i class="fa-regular fa-trash-can"></i> Delete--}}

{{--                                                    </a>--}}
{{--                                                </form>--}}

{{--                                            <form action="{{ route('management.invoices.destroy', $invoice->id) }}"--}}
{{--                                                  style="" class="" method="POST">--}}
{{--                                                @csrf--}}
{{--                                                @method('DELETE')--}}
{{--                                                <a href="javascript:;" class="dropdown-item deleteInvoice">--}}
{{--                                                    <i class="fa-regular fa-trash-can"></i>--}}
{{--                                                    Delete--}}
{{--                                               --}}
{{--                                            </form>--}}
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

        </div>
    </div>
    <div class="card mt-4">
            <div class="card-body">
                <h5>Deleted Invoices</h5>
                <div class="table-responsive mb-3">
                    <table class="table datatable-invoice border-top">
                        <thead>
                            <tr>
                                <th>Biller Name</th>
                                <th>Serial</th>
                                <th>Amount</th>
                                <th>STATUS</th>
                                <th>ACtions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($deleted_invoices as $total_fee)
                                <tr>
                                    <td>{{ $data->first_name . ' ' . $data->last_name }}</td>
                                    <td>
                                        @if (!is_null($total_fee->serial))
                                            {{ $total_fee->serial }}
                                        @else
                                            {{ $total_fee->belong_to }}
                                        @endif
                                    </td>
                                    @php
                                $counter = 0;
                                $totalPrice = $total_fee->price * (1 - $total_fee->discount) * (1 + $total_fee->fees) + $total_fee->additional;
                                foreach ($total_fee->manual_invoices as $manual_invoice) {
                                    $counter += 1;
                                    $totalPrice += $manual_invoice->price * (1 - $manual_invoice->discount) * (1 + $manual_invoice->fees) + $manual_invoice->additional;
                                }
                            @endphp
                            <td>{{ $totalPrice }} {{ $total_fee->currency }}</td>
                                    <td>
                                        {!! $total_fee->status_value !!}
                                        {{-- {!! $total_fee->status == '1'
                                            ? '<span class="badge bg-success">Paid</span>'
                                            : '<span class="badge bg-danger">UnPaid</span>' !!} --}}
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button"
                                                class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <a href="javascript:;" class="dropdown-item">

                                                    <form action="{{ route('management.invoices.restore', $total_fee->id) }}"
                                                        class="d-block" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <span class="deleteStud">
                                                            <i class="fa-solid fa-rotate-right"></i> Restore
                                                        </span>

                                                    </form>
                                                </a>

                                                @permission('delete-invoice')
                                                    <li>
                                                        <form action="{{ route('management.invoices.destroy', $total_fee->id) }}"
                                                            style="" class="d-block" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a href="javascript:;" class="dropdown-item deleteStud">
                                                                <i class="fa-regular fa-trash-can"></i>
                                                                Force Delete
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
        </div>
    </div>
    <!-- /Invoice table -->

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-4">
                        <h3>New Transaction</h3>
                    </div>
                    <form id="editUserForm" action="{{ route('management.accounntanttransaction') }}" method="POST"
                          class="row g-3">

                        @csrf
                        <div class="col-12">

                            <label class="form-label" for="modalEditUserFirstName">Transaction ID</label>
                            <input type="text" value="" name="transaction_id" class="form-control">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserFirstName">TYPE</label>
                            {{-- <input type="text" id="modalEditUserFirstName" name="modalEditUserFirstName"
                            class="form-control" /> --}}

                            <input type="hidden" value="" name="invoiceID" class="invoiceID">
                            <input type="hidden" value="1" name="type">
                            <select name="head" class="form-control" id="">
                                <option disabled>Select type</option>
                                @php
                                    $head = App\Models\Head::orderBy('id')->get();
                                    $currency = App\Models\Currency::orderBy('id')->get();
                                    $getway = App\Models\Payment_mode::orderBy('id')->get();

                                @endphp
                                @foreach ($head as $ite)
                                    <option value="{{ $ite->name }}">{{ $ite->name }}</option>
                                @endforeach
                            </select>

                            <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#addhead">
                                Add new head
                            </a>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">DESCRIPTION</label>
                            <textarea class="form-control"  name="description" rows="1"></textarea>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">BASIC</label>
                            <input type="text" name="basic"  value="0" class="form-control basic"/>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserEmail">ADDITIONAL</label>
                            <input type="text" name="additional" value="0" class="form-control additional"/>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserStatus">Fees</label>
                            <input type="text" name="taxes" value="0" class="form-control taxes"/>

                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditTaxID">TOTAL</label>
                            <input type="text" id="modalEditTaxID" value="0" name="total"
                                   class="form-control modal-edit-tax-id total"/>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserPhone">CURRENCY</label>
                            <select id="modalEditUserStatus" name="currancy" class="form-select currancy">
                                @foreach ($currency as $curre)
                                    <option value='{{ $curre->code }}'>{{ $curre->name }} ({{ $curre->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="modalEditUserStatus">GATEWAY</label>
                            <select id="modalEditUserStatus" name="getway" class="form-select getway">
                                @foreach ($getway as $pay)
                                    <option value='{{ $pay->id }}' >{{ $pay->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                    aria-label="Close">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--/ Edit User Modal -->
    <div class="modal fade" id="addhead" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-4">
                        <h3>New Type</h3>
                    </div>
                    <form id="addheadForm" action="{{ route('management.head.storehead') }}" method="POST"
                          class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label" for="modaladdheadFirstName">TYPE</label>
                            <input type="text" name="name" class="form-control" placeholder="Type name"/>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                    aria-label="Close">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="copyLink" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-4">
                        <h3>Copy Direct link</h3>
                    </div>
                    <ul class="list-group">
                        <li class="list-group-item">
                            <div class="">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="h5 fw-bold">Paypal</div>
                                    <button class="btn btn-primary copy-button" data-linkid="link1"><i
                                            class="fa-regular fa-copy me-2"></i> Copy
                                    </button>

                                </div>
                                <div class="">
                                    <input type="text" class="form-control mt-2" name="" id="link1"
                                           value="https://example.com/link1">
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="h5 fw-bold">Stripe</div>
                                    <button class="btn btn-primary copy-button" data-linkid="link2"><i
                                            class="fa-regular fa-copy me-2"></i> Copy
                                    </button>
                                </div>
                                <div class="">
                                    <input type="text" class="form-control mt-2" name="" id="link2"
                                           value="https://example.com/link2">

                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="h5 fw-bold">Custom</div>
                                    <button class="btn btn-primary copy-button" data-linkid="link3"><i
                                            class="fa-regular fa-copy me-2"></i> Copy
                                    </button>
                                </div>
                                <div class="">
                                    <input type="text" class="form-control mt-2" name="" id="link3"
                                           value="https://example.com/link3">

                                </div>
                            </div>
                        </li>
                        <!-- Add more links as needed -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var buttons = document.querySelectorAll('.invoiceIDbtn');
            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    var invoiceID = this.getAttribute('data-id');
                    document.querySelector('.invoiceID').value = invoiceID;
                    var invoicePrice = this.getAttribute('data-price');
                    document.querySelector('.basic').value = invoicePrice;
                    var invoicePriceh = this.getAttribute('data-additional');
                    document.querySelector('.additional').value = invoicePriceh;
                    var invoicePricef = this.getAttribute('data-taxes');
                    document.querySelector('.taxes').value = invoicePricef;
                    var invoicePricey = this.getAttribute('data-currancy');
                    document.querySelector('.currancy').value = invoicePricey;
                    var invoicePricex = this.getAttribute('data-total');
                    document.querySelector('.total').value = invoicePricex;
                    var invoicegetway = this.getAttribute('data-getway');
                    document.querySelector('.getway').value = invoicegetway;
                });
            });
        });
    </script>
    <script>
        $(function () {
            'use strict';

            $('.deleteStud').on('click', function (e) {
                e.preventDefault();
                var form = $(this).parents('form');
                Swal.fire({
                    html: `Are you sure ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes, I am sure!",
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
            $('.deleteInvoice').on('click', function(e) {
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
                    html: `Are you sure ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes, I am sure!",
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

            $(".getcopy").on("click", function () {
                var serial = $(this).data("serial");
                var Copylinkpaypal = "{{ url('student/pay-invoices/paypal/') }}" + "/" + serial;
                var Copylinkstripe = "{{ url('student/pay-invoices/online-payment/') }}" + "/" + serial;
                var Copylinkcustom = "{{ url('student/pay-invoices/payment/') }}" + "/" + serial;
                $('#link1').val(Copylinkpaypal)
                $('#link2').val(Copylinkstripe)
                $('#link3').val(Copylinkcustom)
            });

            $(".copy-button").on("click", function () {
                var linkId = $(this).data("linkid");
                var inputElement = $("#" + linkId);
                // Select the text in the input element
                inputElement.select();
                inputElement[0].setSelectionRange(0, 99999); /* For mobile devices */
                // Use the Clipboard API to copy the text to the clipboard
                document.execCommand('copy');
                // Provide some visual feedback (optional)
                Swal.fire(
                    'Copied',
                    'Save to your clipboard Successfully',
                    'success'
                );
            });
        });
    </script>
@endsection
@endpermission
