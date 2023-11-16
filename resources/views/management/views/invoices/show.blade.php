@php
    use App\Models\Country;
    use App\Models\Invoice;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
    $system_details = system_details();

@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-invoice.css') }}" />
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
                                        <p class="mb-0">{{ $data->parent->email }}</p>
                                    </div>
                                    <div class="col-xl-6 col-md-12 col-sm-7 col-12">
                                        <h6 class="pb-2">Bill To:</h6>
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td class="pe-3">Total Due:</td>
                                                    <td>{{ $data->currency }}
                                                        @php
                                                            $persinta = $data->price * ($data->fees / 100);
                                                            echo $totalPrice = $data->price + $persinta + $data->additional . ' ' . $data->currency;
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
                                            <th>Course</th>
                                            <th>Qty</th>
                                            <th>Cost</th>
                                            <th>Fees</th>
                                            <th>Additional</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="">
                                                @php
                                                    $courses = App\Models\MemberCourse::select('id', 'serial')
                                                        ->whereIn('id', $data->member_course_id)
                                                        ->get();
                                                @endphp
                                                @foreach ($courses as $course)
                                                    <a class="badge bg-label-info d-block mb-2"
                                                        href="{{ route('management.CourseHistory', $course->id) }}">{{ $course->serial }}</a>
                                                @endforeach
                                            </td>
                                            <td class="">1</td>
                                            <td>{{ $data->price }}</td>
                                            <td>{{ $persinta = $data->price * ($data->fees / 100) . ' (' . $data->fees . ' %)' }}
                                            </td>
                                            <td>{{ $data->additional }}</td>
                                            <td>{{ $totalPrice }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="align-top px-4 py-5">
                                                <p class="mb-2">
                                                    <span class="me-1 fw-medium">Note:</span>
                                                    <span>{{ $data->note ?? '--' }}</span>
                                                </p>
                                            </td>
                                            <td class="text-end px-4 py-5">
                                                <p class="mb-2">Subtotal:</p>
                                                <p class="mb-2">Additional:</p>
                                                <p class="mb-2">Fees:</p>
                                                <p class="mb-0">Total:</p>
                                            </td>
                                            <td class="px-4 py-5">
                                                <p class="fw-medium mb-2">{{ $data->currency }} {{ $data->price }}</p>
                                                <p class="fw-medium mb-2">{{ $data->currency }} {{ $data->additional }}</p>
                                                <p class="fw-medium mb-2">{{ $data->currency }} {{ $persinta }}</p>
                                                <p class="fw-medium mb-0">{{ $data->currency }} {{ $totalPrice }}</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <span class="fw-medium">Note:</span>
                                        <span>It was a pleasure working with you and your team. We hope you will keep us in mind
                                            for
                                            future freelance projects. Thank You!</span>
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
                                <button class="btn btn-primary d-grid w-100 mb-3" data-bs-toggle="offcanvas"
                                    data-bs-target="#sendInvoiceOffcanvas">
                                    <span class="d-flex align-items-center justify-content-center text-nowrap"><i
                                            class="bx bx-paper-plane bx-xs me-1"></i>Send Invoice</span>
                                </button>
                                <button class="btn btn-label-secondary d-grid w-100 mb-3">Download</button>
                                <a class="btn btn-label-secondary d-grid w-100 mb-3" target="_blank"
                                    href="./app-invoice-print.html">
                                    Print
                                </a>
                                <a href="./app-invoice-edit.html" class="btn btn-label-secondary d-grid w-100 mb-3">
                                    Edit Invoice
                                </a>
                                <button class="btn btn-primary d-grid w-100" data-bs-toggle="offcanvas"
                                    data-bs-target="#addPaymentOffcanvas">
                                    <span class="d-flex align-items-center justify-content-center text-nowrap"><i
                                            class="bx bx-dollar bx-xs me-1"></i>Add Payment</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- /Invoice Actions -->
                </div>
            </div>
        </div>
    @endsection
@endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/js/app-invoice-add.js') }}"></script>
@endsection
