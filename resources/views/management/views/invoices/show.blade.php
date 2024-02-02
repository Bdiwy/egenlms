@php
    use App\Models\Country;
    use App\Models\Invoice;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
    $system_details = system_details();
    $manual_invoices = $data->manual_invoices;
    $totalPrice = 0;
    $totalAdds = 0;
    $totalFees = 0;
    $totalDiscount = 0;

    $totalCoursesPrice = 0;
    $totalCoursesAdds = 0;
    $totalCoursesDiscount = 0;
    $totalCoursesFees = 0;

@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-invoice.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <style>
        .align-right {
            text-align: right;
        }
    </style>
@endsection
@permission('show-invoice')

    @section('content')
        <div class="col-12">
            <div class="invoice-preview">
                <div class="row">
                    <!-- Invoice -->
                    <div class="col-xl-9 col-md-8 col-12 mb-md-0 mb-4">
                        <div class="card invoice-preview-card">
                            <div class="card-body">
                                <div
                                    class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column p-sm-3 p-0">
                                    <div class="mb-xl-0 mb-4">
                                        <div class="d-flex svg-illustration mb-3 gap-2">
                                            <span class="app-brand-logo demo">
                                                <img src="{{ asset('storage/' . $system_details->logo) }}" width="40px"
                                                    alt="">
                                            </span>
                                            <span
                                                class="app-brand-text demo text-body fw-bold">{{ $system_details->company_name }}</span>
                                        </div>
                                        <p class="mb-1">{{ $system_details->address }}</p>
                                        <p class="mb-1">{{ $system_details->city }} , {{ $system_details->country }}</p>
                                        <p class="mb-0">{{ $system_details->phone }} , {{ $system_details->whatsapp }} </p>
                                    </div>
                                    <div>
                                        <h4>Invoice #{{ $data->serial }}</h4>
                                        <div class="mb-2">
                                            <span class="me-1">Date :</span>
                                            <span class="fw-medium">{{ $data->due_date }}</span>
                                        </div>
                                        <div>
                                            <span class="me-1">Date Due:</span>
                                            <span class="fw-medium">{{ $data->due_date }}</span>
                                            <p class="mb-0">{!! $data->status_value !!}</p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="my-0" />
                            <div class="card-body">
                                <div class="row p-sm-3 p-0">
                                    <div class="col-xl-6 col-md-12 col-sm-5 col-12 mb-xl-0 mb-md-4 mb-sm-0 mb-4">
                                        <h6 class="pb-2">Invoice To:</h6>

                                        <p class="mb-1">{{ $data->parent->first_name }} {{ $data->parent->last_name }}</p>
                                        <p class="mb-1">{{ full_address($data->parent->city, $data->parent->country) }}</p>
                                        <p class="mb-1">{{ $data->parent->phone }}</p>
                                        <p class="mb-1">{{ $data->parent->email }}</p>

                                    </div>
                                    <div class="col-xl-6 col-md-12 col-sm-7 col-12">
                                        <h6 class="pb-2">Bill To:</h6>
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td class="pe-3">Total Due:</td>
                                                    <td>{{ $data->currency }}
                                                        @php
                                                            $totalCoursePrice = $data->price * (1 + $data->fees - $data->percentage) + $data->additional;
                                                            $totalCoursesPrice += $data->price;
                                                            $totalCoursesFees += $data->fees;
                                                            $totalCoursesAdds += $data->additional;
                                                            $totalCoursesDiscount += $data->percentage;

                                                            $totalPrice_After_TaxAndDiscount = 0;
                                                            foreach ($manual_invoices as $invoice) {
                                                                $totalPrice_After_TaxAndDiscount += $invoice->price * (1 + $invoice->fees - $invoice->percentage) + $invoice->additional;
                                                            }
                                                            echo $totalPrice_After_TaxAndDiscount + ($totalCoursesPrice * (1 + $totalCoursesFees - $totalCoursesDiscount) + $totalCoursesAdds);
                                                        @endphp
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="pe-3">Company name:</td>
                                                    <td>{{ $system_details->company_name }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="pe-3">Country:</td>
                                                    <td>{{ $system_details->country }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table border-top m-0">
                                    <thead>
                                        <tr>
                                            <th>Course/s</th>
                                            <th>Qty</th>
                                            <th>Cost</th>
                                            <th>Fees</th>
                                            <th>Additional</th>
                                            <th>Discount</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                @foreach ($member_courses as $course)
                                                    <a class="badge bg-label-info d-block mb-2"
                                                        href="{{ route($data->group_id ? 'management.GroupDetailes' : 'management.CourseHistory', $course->id) }}">{{ $course->serial }}</a>
                                                @endforeach
                                            </td>
                                            <td>1</td>
                                            <td>{{ $data->price }} {{ $data->currency }}</td>
                                            <td>{{ $data->price * $data->fees . ' (' . $data->fees * 100 . ' %)' }}
                                            </td>
                                            <td>{{ $data->additional }}</td>
                                            <td>{{ $data->price * $data->percentage . ' (' . $data->percentage * 100 . ' %)' }}
                                            <td>{{ $totalCoursePrice }} {{ $data->currency }}</td>
                                        </tr>
                                        @foreach ($data->manual_invoices as $invoice)
                                            <tr>
                                                <td>
                                                    {{ $invoice->member_course_id }}
                                                </td>
                                                <td>1</td>
                                                <td>{{ $invoice->price }} {{ $invoice->currency }}</td>
                                                <td>{{ $invoice->price * $invoice->fees . ' (' . $invoice->fees * 100 . ' %)' }}
                                                </td>
                                                <td>{{ $invoice->additional }}</td>
                                                <td>{{ $invoice->price * $invoice->percentage . ' (' . $invoice->percentage * 100 . ' %)' }}
                                                <td>{{ $invoice->price * (1 + $invoice->fees - $invoice->percentage) + $invoice->additional }}
                                                    {{ $invoice->currency }}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="4" class="align-top px-4 py-5">
                                                <p class="mb-2">
                                                    <span class="me-1 fw-medium">Note:</span>
                                                    <span>{{ $data->note ?? '--' }}</span>
                                                </p>
                                            </td>
                                            <td class="text-end">
                                                <p class="mb-2">Net Price:</p>
                                                <p class="mb-2">Additional:</p>
                                                <p class="mb-2">Discount:</p>
                                                <p class="mb-2">Fees:</p>
                                                <p class="mb-0">Total:</p>
                                            </td>
                                            <td>
                                                @php
                                                    $totalPrice = 0;
                                                    $discountValue = 0;
                                                    $feesValue = 0;
                                                    foreach ($manual_invoices as $invoice) {
                                                        $totalPrice += $invoice->price;
                                                        $totalAdds += $invoice->additional;
                                                        $totalFees += $invoice->fees;
                                                        $totalDiscount += $invoice->percentage;
                                                        $discountValue += $invoice->price * $invoice->percentage;
                                                        $feesValue += $invoice->price * $invoice->fees;
                                                    }
                                                @endphp
                                                <div class="py-3">
                                                    <p class="fw-medium mb-2 align-right">
                                                        {{ $totalPrice + $totalCoursesPrice }} {{ $data->currency }}</p>
                                                    <p class="fw-medium mb-2 align-right">
                                                        {{ $totalAdds + $totalCoursesAdds }} {{ $data->currency }}</p>
                                                    <p class="fw-medium mb-2 align-right">
                                                        {{ $discountValue + $totalCoursesDiscount * $totalCoursesPrice }}
                                                        {{ $data->currency }}
                                                    </p>
                                                    <p class="fw-medium mb-2 align-right">
                                                        {{ $feesValue + $totalCoursesFees * $totalCoursesPrice }}
                                                        {{ $data->currency }}
                                                    </p>
                                                    <p class="fw-medium mb-0 align-right">
                                                        {{ $totalPrice_After_TaxAndDiscount + ($totalCoursesPrice * (1 + $totalCoursesFees - $totalCoursesDiscount) + $totalCoursesAdds) }}
                                                        {{ $data->currency }}
                                                    </p>
                                                </div>

                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 text-center">
                                        {{-- <span class="fw-medium">Note:</span> --}}
                                        <span>Thank you for your trust in us and our business</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Invoice -->

                    <!-- Invoice Actions -->
                    <div class="col-xl-3 col-md-4 col-12 invoice-actions">
                        <div class="card">
                            <div class="card-body">
                                <a class="btn btn-primary w-100 mb-3"
                                    href="{{ route('management.invoices.download', $data->id) }}">Download</a>
                                @if ($data->status != 1)
                                    <a href="{{ route($resource['route'] . '.edit', $data->id) }}"
                                        class="btn btn-label-secondary  w-100 mb-3">
                                        Edit
                                    </a>

                                    @permission('add-invoice')
                                        <a href="javascript:;" data-id="{{ $data->id }}" data-token="{{ csrf_token() }}"
                                            class="btn btn-label-secondary  w-100 mb-3 reSendInvoiceNotifi">
                                            Re-Send
                                        </a>
                                    @endpermission


                                    @permission('paid-invoice')
                                        <a href="javascript:;" data-id="{{ $data->id }}"
                                            class="btn btn-label-secondary  w-100 mb-3 invoiceIDbtn" data-bs-toggle="modal"
                                            data-bs-target="#editUser">
                                            Mark as Paid
                                        </a>
                                    @endpermission
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- /Invoice Actions -->
                </div>
            </div>
        </div>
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
                                <textarea class="form-control" name="description" rows="1"></textarea>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">BASIC</label>
                                <input type="text" name="basic" value="0" class="form-control" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="modalEditUserEmail">ADDITIONAL</label>
                                <input type="text" name="additional" value="0" class="form-control" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="modalEditUserStatus">TAXES</label>
                                <input type="text" name="taxes" value="0" class="form-control" />

                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="modalEditTaxID">TOTAL</label>
                                <input type="text" id="modalEditTaxID" value="0" name="total"
                                    class="form-control modal-edit-tax-id" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="modalEditUserPhone">CURRENCY</label>
                                <select id="modalEditUserStatus" name="currancy" class="form-select">
                                    @foreach ($currency as $curre)
                                        <option value='{{ $curre->code }}'>{{ $curre->name }} ({{ $curre->code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="modalEditUserStatus">GATEWAY</label>
                                <select id="modalEditUserStatus" name="getway" class="form-select">
                                    @foreach ($getway as $pay)
                                        <option value='{{ $pay->name }}'>{{ $pay->name }}</option>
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
                                <input type="text" name="name" class="form-control" placeholder="Type name" />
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
    @endsection
@endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/js/app-invoice-add.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script>
        $('.invoiceIDbtn').on('click', function() {
            var id = $(this).data('id');
            $('.invoiceID').val(id);
        })

        $('.reSendInvoiceNotifi').on('click', function(e) {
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
                        beforeSend: function() {

                        },
                        success: function(data) {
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
