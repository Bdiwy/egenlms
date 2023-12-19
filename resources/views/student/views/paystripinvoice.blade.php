@php
    $system_info = system_details();
@endphp
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-default"
      data-assets-path="{{ asset('storage/assets') . '/' }}" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>{{ $system_info->company_name }}</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    {{--
    <link rel="icon" type="image/x-icon" href="{{asset('storage/assets/img/favicon/favicon.ico')}}" /> --}}

    @include('student.includes.styles')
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
                        <section class="section-py bg-body first-section-pt">
                            <div class="container">
                                <div class="card px-3">
                                    <div class="row">
                                        <div class="col-lg-7 card-body border-end">
                                            <div class="row p-sm-3 p-0">
                                                <div class="col-md-6 mb-md-0 mb-4">
                                                    <div class="d-flex svg-illustration mb-4 gap-2">
                                                            <span class="app-brand-logo demo">
                                                                <img src="{{ asset('storage/' . $system_info->logo) }}"
                                                                     style="width:100px" alt="">
                                                                <span
                                                                    class="app-brand-text demo text-body fw-bold">{{ $system_info->company_name }}</span>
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
                                                                       value="{{ $data->serial }}" id="invoiceId" />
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
                                                                       placeholder="YYYY-MM-DD" />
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
                                                        {{ $system_info->address }}</p>
                                                    <p class="mb-1"><i class="fa-solid fa-phone"></i>
                                                        {{ $system_info->phone }} </p>
                                                    <p class="mb-1"><i class="fa-brands fa-whatsapp"></i>
                                                        {{ $system_info->whatsapp }}
                                                    </p>
                                                    <p class="mb-1"><i class="fa-regular fa-envelope"></i>
                                                        {{ $system_info->email_info }}</p>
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

                                            <hr class="my-4 mx-n4" />



                                            <h4 class="mt-2 mb-4">Billing Details</h4>
                                            <div>
                                                @for ($i = 0; $i < $courses->count(); $i++)
                                                    <div class="repeater-wrapper pt-0 pt-md-4" data-repeater-item>
                                                        <div class="d-flex border rounded position-relative pe-0">
                                                            <div class="row w-100 m-0 p-3">
                                                                <div class="col-md-6 col-12 mb-md-0 mb-3 ps-md-0">
                                                                    <p class="mb-2 repeater-title">Course</p>
                                                                    <select
                                                                        class="form-select course_id_details mb-2"
                                                                        disabled>
                                                                        <option value="{{ $courses[$i]->id }}"
                                                                                selected
                                                                                data-price='{{ $courses[$i]->price }}'>
                                                                            {{ course_name($courses[$i]->course_id) }}
                                                                            ({{ student_name($courses[$i]->family_member_id) }})
                                                                        </option>

                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3 col-12 mb-md-0 mb-3">
                                                                    <p class="mb-2 repeater-title">Cost</p>
                                                                    <input type="number"
                                                                           id="cost{{ $i }}"
                                                                           class="form-control invoice-item-price mb-2"
                                                                           placeholder="00" readonly min=""
                                                                           value="{{ $courses[$i]->price }}" />
                                                                </div>
                                                                <div class="col-md-2 col-12 mb-md-0 mb-3">
                                                                    <p class="mb-2 repeater-title">Qty</p>
                                                                    <input type="number"
                                                                           class="form-control invoice-item-qty"
                                                                           placeholder="1" min="1"
                                                                           value="1" readonly />
                                                                </div>
                                                                <div class="col-md-1 col-12 pe-0">
                                                                    <p class="mb-2 repeater-title">Price</p>
                                                                    <p class="mb-0 prices">
                                                                        {{ $courses[$i]->price }}</p>
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="d-flex flex-column align-items-center repeater-wrapper-delete justify-content-between border-start p-2">
                                                                <i class="bx bx-x fs-4 text-muted cursor-pointer"
                                                                   data-repeater-delete></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor
                                                <hr>
                                                <div class="mb-3">
                                                    <label for="note"
                                                           class="form-label fw-medium">Note:</label>
                                                    <textarea class="form-control" rows="2" placeholder="Invoice note" disabled> {{ $data->note }}</textarea>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-lg-5 card-body">
                                            <h4 class="mb-2">Invoice Summary</h4>
                                            <p class="pb-2 mb-0">
                                                It can help you manage and service orders before,<br />
                                                during and after fulfilment.
                                            </p>
                                            <div class="bg-lighter p-4 rounded mt-4">
                                                <p>Total amount of invoice</p>
                                                <div class="d-flex align-items-center">
                                                    <h1 class="text-heading display-3">{{ $data->currency }}
                                                        {{ $data->price }}</h1>
                                                    <sub>/month</sub>
                                                </div>
                                            </div>
                                            <div>
                                                <div
                                                    class="d-flex justify-content-between align-items-center mt-3">
                                                    <p class="mb-0">Subtotal</p>
                                                    <h6 class="mb-0">{{ $data->currency }} {{ $data->price }}
                                                    </h6>
                                                </div>
                                                <div
                                                    class="d-flex justify-content-between align-items-center mt-3">
                                                    <p class="mb-0">Tax</p>
                                                    <h6 class="mb-0">0</h6>
                                                </div>
                                                <hr />
                                                <div
                                                    class="d-flex justify-content-between align-items-center mt-3 pb-1">
                                                    <p class="mb-0">Total</p>
                                                    <h6 class="mb-0">{{ $data->currency }} {{ $data->price }}
                                                    </h6>
                                                </div>

                                            </div>
                                            @if ($data->status == '0')
                                                <div id="form-credit-card" class="">
                                                    <h4 class="mt-2">Pay by Card </h4>
                                                    <form id="payment-form" action="">
                                                        <div id="payment-element">

                                                        </div>

                                                        <button id="submit" class="mt-2 btn btn-success">
                                                            <div class="spinner hidden" id="spinner"></div>
                                                            <span id="button-text">Pay now</span>
                                                            <i class="bx bx-right-arrow-alt scaleX-n1-rtl"></i>
                                                        </button>
                                                        <div id="payment-message" class="hidden"></div>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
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

<script src="https://js.stripe.com/v3/"></script>

<script type="text/javascript">
    // This is a public sample test API key.
    // Don’t submit any personally identifiable information in requests made with this key.
    // Sign in to see your own test API key embedded in code samples.
    const stripe = Stripe("{{env('PUBLISHABLE_KEY')}}");

    // The items the customer wants to buy

    let elements;

    initialize();
    checkStatus();

    document
        .querySelector("#payment-form")
        .addEventListener("submit", handleSubmit);

    // Fetches a payment intent and captures the client secret
    async function initialize() {
        {{--const { clientSecret } = await fetch("{{route('student.paymentIntents',$data->serial)}}", {--}}
        {{--    method: "POST",--}}
        {{--    headers: { "Content-Type": "application/json" },--}}
        {{--    body: JSON.stringify({--}}
        {{--        "_token" : "{{csrf_token()}}"--}}
        {{--    }),--}}
        {{--}).then((r) => r.json());--}}

        elements = stripe.elements({!!  $secdrft!!});

        // const paymentElementOptions = {
        //     layout: "tabs",
        // };
        //
        const paymentElement = elements.create("payment");
        paymentElement.mount("#payment-element");
    }

    async function handleSubmit(e) {
        e.preventDefault();
        setLoading(true);

        const { error } = await stripe.confirmPayment({
            elements,
            confirmParams: {
                // Make sure to change this to your payment completion page
                return_url: "{{route('student.stripe.success.payment',base64_encode($data->serial))}}",
                receipt_email: emailAddress,
            },
        });

        // This point will only be reached if there is an immediate error when
        // confirming the payment. Otherwise, your customer will be redirected to
        // your `return_url`. For some payment methods like iDEAL, your customer will
        // be redirected to an intermediate site first to authorize the payment, then
        // redirected to the `return_url`.
        if (error.type === "card_error" || error.type === "validation_error") {
            showMessage(error.message);
        } else {
            showMessage("An unexpected error occurred.");
        }

        setLoading(false);
    }

    // Fetches the payment intent status after payment submission
    async function checkStatus() {
        const clientSecret = new URLSearchParams(window.location.search).get(
            "payment_intent_client_secret"
        );

        if (!clientSecret) {
            return;
        }

        const { paymentIntent } = await stripe.retrievePaymentIntent(clientSecret);

        switch (paymentIntent.status) {
            case "succeeded":
                showMessage("Payment succeeded!");
                break;
            case "processing":
                showMessage("Your payment is processing.");
                break;
            case "requires_payment_method":
                showMessage("Your payment was not successful, please try again.");
                break;
            default:
                showMessage("Something went wrong.");
                break;
        }
    }

    // ------- UI helpers -------

    function showMessage(messageText) {
        const messageContainer = document.querySelector("#payment-message");

        messageContainer.classList.remove("hidden");
        messageContainer.textContent = messageText;

        setTimeout(function () {
            messageContainer.classList.add("hidden");
            messageContainer.textContent = "";
        }, 4000);
    }

    // Show a spinner on payment submission
    function setLoading(isLoading) {
        if (isLoading) {
            // Disable the button and show a spinner
            document.querySelector("#submit").disabled = true;
            document.querySelector("#spinner").classList.remove("hidden");
            document.querySelector("#button-text").classList.add("hidden");
        } else {
            document.querySelector("#submit").disabled = false;
            document.querySelector("#spinner").classList.add("hidden");
            document.querySelector("#button-text").classList.remove("hidden");
        }
    }
</script>

</body>

</html>
