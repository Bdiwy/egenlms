@php
    $manual_invoices = $data->manual_invoices;

    $coursePrice = $data->price;
    $courseAdds = $data->additional;
    $courseFees = $data->fees;
    $courseDiscount = $data->discount;

    $total_net_price = $coursePrice;
    $totalAdds = $courseAdds;
    $totalFees = $courseFees;
    $totalDiscount = $courseDiscount;
@endphp

    <!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-default"
      data-assets-path="{{ asset('storage/assets') . '/' }}" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>
    @php
        $system_details = system_details();
    @endphp
    <title>{{ $system_details->company_name }}</title>

    <meta name="description" content=""/>
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $system_details->logo) }}"/>

    <!-- Favicon -->
    {{--
    <link rel="icon" type="image/x-icon" href="{{asset('storage/assets/img/favicon/favicon.ico')}}" /> --}}

    @include('student.includes.styles')
    <style>
        .align-right {
            text-align: right;
        }
    </style>
    <script>
        var link = "{{ url('/') }}";
    </script>
    @yield('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">

</head>

<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        <!-- Menu -->
        @include('student.includes.sidemenu')
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">

            <!--  BEGIN NAVBAR  -->
            {{-- @include('student.includes.navbar') --}}
            <!--  END NAVBAR  -->
            <!-- Content wrapper -->
            <div class="content-wrapper">
                <!-- Content -->

                <div class="container-xxl flex-grow-1 container-p-y">

                    <div class="row">
                        <div class="col-12">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if (\Session::has('danger'))
                                @foreach ((array) Session::get('danger') as $alert)
                                    <div class="alert alert-danger alert-dismissible" role="alert">

                                        {{ $alert }} s
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                aria-label="Close"></button>
                                    </div>
                                @endforeach
                            @endif
                            @if (\Session::has('success'))
                                <div class="alert alert-success alert-dismissible" role="alert">
                                    {{ \Session::get('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                </div>
                            @endif
                        </div>
                        <div class="d-block d-md-none">
                            {{-- Moblie (small scereen) --}}
                            <section class="section-py bg-body first-section-pt">
                                <div class="container">
                                    <div class="card px-3">
                                        <div class="row">
                                            <div class="col-lg-7 card-body border-end">
                                                <div class="row p-sm-3 p-0">
                                                    <div class="col-md-6 mb-md-0 ">
                                                        <div class="d-flex svg-illustration mb-4 gap-2">
                                                            <span class="app-brand-logo demo">
                                                                <img
                                                                    src="{{ asset('storage/' . system_details()->logo) }}"
                                                                    style="width:50px" alt="">
                                                                <span
                                                                    class="app-brand-text demo text-body fw-bold">{{ system_details()->company_name }}</span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="container">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="row mb-2">
                                                                    <div class="col-6 mt-3 mb-sm-0">
                                                                        <span
                                                                            class="h4 text-capitalize mb-0 text-nowrap">Invoice #</span>
                                                                    </div>
                                                                    <div
                                                                        class="col-6 mt-2 d-flex justify-content-md-end">
                                                                        <div class="w-100">
                                                                            <input type="text" name="serial" disabled
                                                                                   class="form-control"
                                                                                   placeholder="3905"
                                                                                   value="{{ $data->serial }}"
                                                                                   id="invoiceId"/>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6 mt-3 mb-sm-0">
                                                                        <span class="fw-normal">Due Date:</span>
                                                                    </div>
                                                                    <div
                                                                        class="col-6 mt-2 d-flex justify-content-md-end">
                                                                        <div class="w-100">
                                                                            <input type="text" name="due_date" disabled
                                                                                   value="{{ $data->due_date }}"
                                                                                   class="form-control date-picker"
                                                                                   placeholder="YYYY-MM-DD"/>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6 mb-2 mb-sm-0 mt-2">
                                                                        <span class="fw-normal">Invoice Status:</span>
                                                                    </div>
                                                                    <div
                                                                        class="col-6 mt-2 d-flex justify-content-md-end">
                                                                        <div class="w-100">
                                                                            {!! $data->status == '1' ? '<span class="badge bg-success">Paid</span>' : '<span class="badge bg-danger">UnPaid</span>' !!}
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @php
                                                    $final_total_price = $data->price * (1 - $data->discount) * (1 + $data->fees) + $data->additional;
                                                    foreach ($manual_invoices as $invoice) {
                                                        $final_total_price += $invoice->price * (1 - $invoice->discount) * (1 + $invoice->fees) + $invoice->additional;
                                                        $total_net_price += $invoice->price;
                                                        $totalAdds += $invoice->additional;
                                                        $totalFees += $invoice->fees;
                                                        $totalDiscount += $invoice->discount;
                                                    }
                                                @endphp
                                                <div class="col-lg-5 card-body">
                                                    <span class="mb-2 h3 ">Invoice Summary</span>
                                                   <a href="#details"> Details <i class="fa-solid fa-arrow-down"></i> </a>
                                                    <p class="pb-2 mb-0">
                                                        It can help you manage and service orders before,
                                                        during and after fulfilment.
                                                    </p>
                                                    <div class="bg-lighter p-4 rounded mt-4">
                                                        <p>Total amount of invoice</p>
                                                        <div class="d-flex align-items-center">
                                                            <h1 class="text-heading display-3">{{ $data->currency }}
                                                                {{ round($final_total_price, 1) }}
                                                            </h1>
                                                            <sub>/month</sub>
                                                        </div>
                                                    </div>
                                                    @if ($data->status == '0')
                                                        <div class="card mt-4">
                                                            <div class="card-header">
                                                                <h5 class="card-title">Payment method</h5>
                                                            </div>

                                                            <div class="card-body mx-auto" style="width:100%">
                                                                <div id="paypal-button-container"></div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 col-sm-5 col-12 mb-sm-0 ">
                                                        <h6 class="pb-2 mb-0">Invoice To:</h6>
                                                        <p class="mb-1">{{ $data->parent->first_name }}
                                                            {{ $data->parent->last_name }}</p>
                                                        <p class="mb-1">
                                                            {{ full_address($data->parent->city, $data->parent->country) }}
                                                        </p>
                                                        <p class="mb-1">{{ $data->parent->phone }}</p>
                                                        <p class="mb-0">{{ $data->parent->email }}</p>
                                                    </div>
                                                </div>
                                                <hr class="my-4 mx-n4"/>
                                            </div>

                                            <div class="container" id="details" >
                                                <h4 class="">Billing Details</h4>
                                                @if ($data)
                                                    @if(!empty($courses))
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Course/s</span>
                                                            <span class="ms-3">
                                                       @foreach ($courses as $course)
                                                                    <a class="badge bg-label-info d-block mb-2"
                                                                       href="{{ route($data->group_id ? 'management.GroupDetailes' : 'management.CourseHistory', $course->id) }}">{{ $course->serial }}</a>
                                                                @endforeach
                                                          </span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Cost</span>
                                                            <span
                                                                class="ms-3">{{ $data->price }} {{ $data->currency }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Discount</span>
                                                            <span
                                                                class="ms-3">{{ $data->price * $data->discount . ' (' . $data->discount * 100 . ' %)' }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Fees</span>
                                                            <span
                                                                class="ms-3">{{ $data->price * (1 - $data->discount) * $data->fees . ' (' . $data->fees * 100 . ' %)' }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Additional</span>
                                                            <span class="ms-3">{{ $data->additional }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Price</span>
                                                            <span
                                                                class="ms-3">{{ $data->price * (1 - $data->discount) * (1 + $data->fees) + $data->additional }} {{ $data->currency }}</span>
                                                        </div>
                                                    @endif
                                                    <hr>
                                                    @foreach ($manual_invoices as $invoice)
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Course/s</span>
                                                            <span class="ms-3">{{ $invoice->member_course_id }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Cost</span>
                                                            <span
                                                                class="ms-3">{{ $invoice->price }} {{ $invoice->currency }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Discount</span>
                                                            <span
                                                                class="ms-3">{{ $invoice->price * $invoice->discount . ' (' . $invoice->discount * 100 . ' %)' }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Fees</span>
                                                            <span
                                                                class="ms-3">{{ $invoice->price * (1 - $invoice->discount) * $invoice->fees . ' (' . $invoice->fees * 100 . ' %)' }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Additional</span>
                                                            <span class="ms-3">{{ $invoice->additional }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span class="ms-3">Price</span>
                                                            <span
                                                                class="ms-3">{{ $invoice->price * (1 + $invoice->fees) * (1 - $invoice->discount) + $invoice->additional }} {{ $invoice->currency }}</span>
                                                        </div>
                                                    @endforeach

                                                    <p class="mb-2">
                                                        <span class="me-1 fw-medium">Note:</span>
                                                        <span>{{ $data->note ?? '--' }}</span>
                                                    </p>
                                                    @php
                                                        $discountValue = $data->price * $data->discount;
                                                        $feesValue = $data->price * (1 - $data->discount) * $data->fees;
                                                        foreach ($manual_invoices as $invoice) {
                                                            $feesValue += $invoice->price * (1 - $invoice->discount) * $invoice->fees;
                                                            $discountValue += $invoice->price * $invoice->discount;
                                                        }
                                                    @endphp
                                                    <div class="py-3">
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Net Price:</span>
                                                            <span
                                                                class="fw-medium">{{ round($total_net_price, 1) }} {{ $data->currency }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Fees:</span>
                                                            <span
                                                                class="fw-medium">+ {{ round($feesValue, 1) }} {{ $data->currency }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Discount:</span>
                                                            <span
                                                                class="fw-medium">- {{ round($discountValue, 1) }} {{ $data->currency }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Additional:</span>
                                                            <span
                                                                class="fw-medium">{{ round($totalAdds, 1) }} {{ $data->currency }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-0">
                                                            <span>Total:</span>
                                                            <span
                                                                class="fw-medium">{{ round($final_total_price, 1) }} {{ $data->currency }}</span>
                                                        </div>
                                                    </div>
                                            </div>
                                            @else
                                                <div class="badge bg-label-danger">
                                                    Error, missing data!
                                                </div>
                                            @endif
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
                            </section>

                        </div>
                        <div class="d-none d-md-block">
                            {{-- Web screen --}}
                            <section class="section-py bg-body first-section-pt">
                                <div class="container">
                                    <div class="card px-3">
                                        <div class="row">
                                            <div class="col-lg-7 card-body border-end">
                                                <div class="row p-sm-3 p-0">
                                                    <div class="col-md-6 mb-md-0 mb-4">
                                                        <div class="d-flex svg-illustration mb-4 gap-2">
                                                            <span class="app-brand-logo demo">
                                                                <img
                                                                    src="{{ asset('storage/' . system_details()->logo) }}"
                                                                    style="width:100px" alt="">
                                                                <span
                                                                    class="app-brand-text demo text-body fw-bold">{{ system_details()->company_name }}</span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="row mb-2">
                                                            <div class="col-sm-6 mt-3 mb-sm-0 ">
                                                                <span
                                                                    class="h4 text-capitalize mb-0 text-nowrap">Invoice
                                                                    #</span>
                                                            </div>
                                                            <div class="col-sm-6 mt-2 d-flex justify-content-md-end">
                                                                <div class="w-px-150">

                                                                    <input type="text" name="serial" disabled
                                                                           class="form-control" placeholder="3905"
                                                                           value="{{ $data->serial }}" id="invoiceId"/>
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-6 mt-3 mb-sm-0 ">
                                                                <span class="fw-normal">Due Date:</span>
                                                            </div>
                                                            <div class="col-sm-6 d-flex mt-2 justify-content-md-end">
                                                                <div class="w-px-150">
                                                                    <input type="text" name="due_date" disabled
                                                                           value="{{ $data->due_date }}"
                                                                           class="form-control date-picker"
                                                                           placeholder="YYYY-MM-DD"/>
                                                                </div>
                                                            </div>


                                                            <div class="col-sm-6 mb-2 mb-sm-0 mt-2 ">
                                                                <span class="fw-normal">Invoice Status:</span>
                                                            </div>
                                                            <div class="col-sm-6 d-flex mt-2 justify-content-md-end">
                                                                <div class="w-px-150">
                                                                    <td>
                                                                        {!! $data->status == '1'
                                                                            ? '<span class="badge bg-success">Paid</span>'
                                                                            : '<span class="badge bg-danger">UnPaid</span>' !!}</td>
                                                                    <td>
                                                                </div>
                                                            </div>


                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6 class="pb-2 mb-0">Billing To:</h6>

                                                        <p class="mb-1"><i class="fa-solid fa-location-dot"></i>
                                                            {{ system_details()->address }}</p>
                                                        <p class="mb-1"><i class="fa-solid fa-phone"></i>
                                                            {{ system_details()->phone }} </p>
                                                        <p class="mb-1"><i class="fa-brands fa-whatsapp"></i>
                                                            {{ system_details()->whatsapp }}
                                                        </p>
                                                        <p class="mb-1"><i class="fa-regular fa-envelope"></i>
                                                            {{ system_details()->email_info }}</p>
                                                    </div>
                                                    <div class="col-md-6 col-sm-5 col-12 mb-sm-0 mb-4">
                                                        <h6 class="pb-2 mb-0">Invoice To:</h6>
                                                        <p class="mb-1">{{ $data->parent->first_name }}
                                                            {{ $data->parent->last_name }}</p>
                                                        <p class="mb-1">
                                                            {{ full_address($data->parent->city, $data->parent->country) }}
                                                        </p>
                                                        <p class="mb-1">{{ $data->parent->phone }}</p>
                                                        <p class="mb-0">{{ $data->parent->email }}</p>
                                                    </div>
                                                </div>

                                                <hr class="my-4 mx-n4"/>

                                                <h4 class="mt-2 mb-4">Billing Details</h4>
                                                @php
                                                    $final_total_price = $data->price * (1 - $data->discount) * (1 + $data->fees) + $data->additional;
                                                    foreach ($manual_invoices as $invoice) {
                                                        $final_total_price += $invoice->price * (1 - $invoice->discount) * (1 + $invoice->fees) + $invoice->additional;
                                                        $total_net_price += $invoice->price;
                                                        $totalAdds += $invoice->additional;
                                                        $totalFees += $invoice->fees;
                                                        $totalDiscount += $invoice->discount;
                                                    }
                                                @endphp

                                                @if ($data)
                                                    <div class="table-responsive">
                                                        <table class="table border-top m-0">
                                                            <thead>
                                                            <tr>
                                                                <th>Course/s</th>
                                                                <th>Cost</th>
                                                                <th>Discount</th>
                                                                <th>Fees</th>
                                                                <th>Additional</th>
                                                                <th>Price</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @if(!empty($courses))
                                                                <tr>
                                                                    <td>
                                                                        @foreach ($courses as $course)
                                                                            <a class="badge bg-label-info d-block mb-2"
                                                                               href="{{ route($data->group_id ? 'management.GroupDetailes' : 'management.CourseHistory', $course->id) }}">{{ $course->serial }}</a>
                                                                        @endforeach
                                                                    </td>
                                                                    <td>{{ $data->price }} {{ $data->currency }}</td>
                                                                    <td>{{ $data->price * $data->discount . ' (' . $data->discount * 100 . ' %)' }}
                                                                    </td>
                                                                    <td>{{ $data->price * (1 - $data->discount) * $data->fees . ' (' . $data->fees * 100 . ' %)' }}
                                                                    </td>
                                                                    <td>{{ $data->additional }}</td>
                                                                    <td>{{ $data->price * (1 - $data->discount) * (1 + $data->fees) + $data->additional }} {{ $data->currency }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @foreach ($manual_invoices as $invoice)
                                                                <tr>
                                                                    <td>
                                                                        {{ $invoice->member_course_id }}
                                                                    </td>
                                                                    <td>{{ $invoice->price }}
                                                                        {{ $invoice->currency }}</td>
                                                                    <td>{{ $invoice->price * $invoice->discount . ' (' . $invoice->discount * 100 . ' %)' }}
                                                                    <td>{{ $invoice->price * (1 - $invoice->discount) * $invoice->fees . ' (' . $invoice->fees * 100 . ' %)' }}
                                                                    <td>{{ $invoice->additional }}</td>
                                                                    <td>{{ $invoice->price * (1 + $invoice->fees) * (1 - $invoice->discount) + $invoice->additional }}
                                                                        {{ $invoice->currency }}</td>
                                                                </tr>
                                                            @endforeach
                                                            <tr>
                                                                <td colspan="3" class="align-top py-5">
                                                                    <p class="mb-2">
                                                                        <span class="me-1 fw-medium">Note:</span>
                                                                        <span>{{ $data->note ?? '--' }}</span>
                                                                    </p>
                                                                </td>
                                                                <td class="text-end">
                                                                    <p class="mb-2">Net Price:</p>
                                                                    <p class="mb-2">Fees:</p>
                                                                    <p class="mb-2">Discount:</p>
                                                                    <p class="mb-2">Additional:</p>
                                                                    <p class="mb-0">Total:</p>
                                                                </td>
                                                                <td class="px-4 py-5">
                                                                    @php
                                                                        $discountValue = $data->price * $data->discount;
                                                                        $feesValue = $data->price * (1 - $data->discount) * $data->fees;
                                                                        foreach ($manual_invoices as $invoice) {
                                                                            $feesValue += $invoice->price * (1 - $invoice->discount) * $invoice->fees;
                                                                            $discountValue += $invoice->price * $invoice->discount;
                                                                        }
                                                                    @endphp
                                                                    <div class="py-3">
                                                                        <p class="fw-medium mb-2 align-right">
                                                                            {{ round($total_net_price, 1) }}
                                                                            {{ $data->currency }}</p>
                                                                        <p class="fw-medium mb-2 align-right">
                                                                            +
                                                                            {{ round($feesValue, 1) }}
                                                                            {{ $data->currency }}
                                                                        </p>
                                                                        <p class="fw-medium mb-2 align-right">
                                                                            -
                                                                            {{ round($discountValue, 1) }}
                                                                            {{ $data->currency }}
                                                                        </p>
                                                                        <p class="fw-medium mb-2 align-right">
                                                                            {{ round($totalAdds, 1) }}
                                                                            {{ $data->currency }}</p>
                                                                        <p class="fw-medium mb-0 align-right">
                                                                            {{ round($final_total_price, 1) }}
                                                                            {{ $data->currency }}
                                                                        </p>
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @else
                                                    <tr>
                                                        <td>
                                                            <div class="badge bg-label-danger">
                                                                Error, missing data!
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif

                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-12 text-center">
                                                            {{-- <span class="fw-medium">Note:</span> --}}
                                                            <span>Thank you for your trust in us and our business</span>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                            <div class="col-lg-5 card-body">
                                                <h4 class="mb-2">Invoice Summary</h4>
                                                <p class="pb-2 mb-0">
                                                    It can help you manage and service orders before,<br/>
                                                    during and after fulfilment.
                                                </p>
                                                <div class="bg-lighter p-4 rounded mt-4">
                                                    <p>Total amount of invoice</p>
                                                    <div class="d-flex align-items-center">
                                                        <h1 class="text-heading display-3">{{ $data->currency }}
                                                            {{ round($final_total_price, 1) }}
                                                        </h1>
                                                        <sub>/month</sub>
                                                    </div>
                                                </div>
                                                @if ($data->status == '0')
                                                    <div class="card mt-4">
                                                        <div class="card-header">
                                                            <h5 class="card-title">Payment method</h5>
                                                        </div>

                                                        <div class="card-body mx-auto" style="width:100%">
                                                            <div id="paypal-button-container"></div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                        </div>
                        <form id="form_to__payment" action="" method="POST">
                            @csrf

                        </form>


                    </div>

                </div>
                <!-- / Content -->

                <!-- Footer -->
                @include('student.includes.footer')
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
</div>
<!-- / Layout wrapper -->


<!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
@include('student.includes.scripts')
<!-- END GLOBAL MANDATORY SCRIPTS -->
<script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>


<!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
<script src="{{ asset('storage/assets/vendor/libs/cleavejs/cleave.js') }}"></script>
<script src="{{ asset('storage/assets/js/front-main.js') }}"></script>
<script src="{{ asset('storage/assets/js/front-page-payment.js') }}"></script>
@if ($data->status == '0')
    @include('student.components.payment_files')
    <script>
        $('.template-customizer-core-css').each(function () {
            var searchTerm = $(this).attr('href');
            if (searchTerm.indexOf("dark") !== -1) {
                $('.paypal-button-container.paypal-button-layout-vertical').css({
                    backgroundColor: '#2b2c40!important'
                });
            }
        })
    </script>
@endif

</body>

</html>
