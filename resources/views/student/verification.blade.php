<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ asset('storage/assets') . '/' }}" data-template="vertical-menu-template-free">
@php
    $system_details = system_details();
    $companyName = $system_details->company_name;
@endphp

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />


    <title>{{ $companyName }}| Dashboard</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $system_details->logo) }}" />

    @include('student.includes.styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-auth.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">

    <script>
        var link = "{{ url('/') }}";
    </script>
    <style>
        .swal2-backdrop-show {
            z-index: 99999 !important;
        }

        .iti {
            display: block;
        }
    </style>

</head>

<body>
    <div class="container">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner" style="max-width: 430px">
                <!-- Register -->
                <div class="card">
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center">
                            <a href="javascript:;" class="app-brand-link gap-2">
                                <span class="app-brand-logo demo">

                                    <img src="{{ asset('storage/' . $system_details->logo) }}" width="30px"
                                        alt="">
                                </span>
                                <span
                                    class="app-brand-text demo text-body fw-bolder text-uppercase">{{ $companyName ?? 'LMS' }}</span>
                            </a>
                        </div>
                        <!-- /Logo -->
                        <h4 class="mb-2">Welcome to {{ $companyName ?? 'LMS' }}! 👋</h4>
                        <p class="mb-4">Before letting you in, you must verify your phone number</p>

                        <form id="formVerification" class="mb-3" action="{{ route('student.verify.form') }}"
                            method="POST">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @csrf
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="code" class="form-label">Enter Code</label>
                                    <input type="number" class="form-control" id="code" name="code"
                                        placeholder="Verification Code" maxlength="6" required />
                                </div>
                            </div>
                            <p class="mb-4">Code has been sent to <span
                                    class="fw-bolder">+{{ Auth::guard('student')->user()->phone }} </span> on whatsapp
                                <br> valid
                                for 5 minutes
                            </p>

                            <div class="d-flex justify-content-start align-items-center">
                                <button class="mt-1 btn btn-label-success d-grid w-30" id="submit">Verify</button>
                                <button class="mt-1 ms-2 btn btn-label-primary d-grid w-30" id="resendButton"
                                    onclick="resend()" disabled>Resend (120s)</button>
                            </div>
                            <div class="fw-bolder fs-20 mt-3"
                                style="cursor: pointer; text-decoration: underline; color: blue; font-size:10px;"
                                id="change-phone">Not Your
                                Phone Number ?</div>


                        </form>
                    </div>
                </div>
                <!-- /Verification -->
                <div class="card mt-3" id="change-phone-card" hidden>
                    <div class="card-body">
                        <div>
                            <label for="number" class="form-label">New Number</label>
                            <input type="number" class="form-control" id="phone" name="phone"
                                placeholder="xxxxxxxxxx" required />
                            <div class="d-flex mt-3">
                                <button class="btn btn-label-primary d-grid w-30" id="change-number"
                                    onclick="handleChangeNumber()">Change</button>
                                <button class="ms-2 btn btn-label-danger d-grid w-30" id="cancel"
                                    onclick="handleCancelChange()">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Change-Phone -->
            </div>
        </div>
    </div>

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    @include('student.includes.scripts')
    <!-- END GLOBAL MANDATORY SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>

    <script>
        const code = document.querySelector("#code");
        const submit = document.querySelector("#submit");
        const input = document.querySelector("#phone");

        const iti = window.intlTelInput(input, {
            separateDialCode: true,
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
        });

        $('#code').on("input", function() {
            if (code.value.length > code.maxLength) code.value = code.value.slice(0, code.maxLength);
        });

        function handleChangeNumber() {
            const input = document.querySelector("#phone");
            var newPhone = document.getElementById('phone').value;
            if (input.value.trim() != "") {
                const number = iti.getNumber();
                const countryData = iti.getSelectedCountryData();
                $.ajax({
                    url: "{{ route('student.verify.change') }}",
                    type: 'get',
                    data: {
                        'phone': newPhone,
                        'code': countryData.dialCode,
                    },
                    beforeSend: function() {
                        $(this).html(
                            `<div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div>`
                        );
                    },
                    success: function(data) {
                        if (data.status == 1) {
                            Swal.fire({
                                title: 'Success',
                                text: data.msg,
                                icon: 'success',
                                padding: '2em'
                            });
                            setTimeout(function() { // wait for 5 secs(2)
                                location.reload(); // then reload the page.(3)
                            }, 2000);
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.msg,
                                icon: 'error',
                                padding: '2em'
                            })
                        }
                    },
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: "Please Add a Valid Phone Number",
                    icon: 'error',
                    padding: '2em'
                })
            }
        }

        // Get the span element by its ID
        var mySpan = document.getElementById('change-phone');
        var changePhoneCard = document.getElementById('change-phone-card');

        // Define the function to be executed when the span is clicked
        function handleClick() {
            mySpan.hidden = true
            changePhoneCard.hidden = false
        }

        function handleCancelChange() {
            mySpan.hidden = false
            changePhoneCard.hidden = true
        }

        mySpan.addEventListener('click', handleClick);
    </script>

    <script>
        let seconds = 120;
        let timer;

        function startTimer() {
            timer = setInterval(function() {
                document.getElementById('resendButton').innerText = 'Resend (' + seconds + 's)';
                seconds--;

                if (seconds < 0) {
                    clearInterval(timer);
                    document.getElementById('resendButton').disabled = false;
                    document.getElementById('resendButton').innerText = 'Resend';
                }
            }, 1000);
        }

        function resend() {
            $.ajax({
                url: "{{ route('student.resend') }}",
                type: 'get',

                beforeSend: function() {
                    $(this).html(
                        `<div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div>`
                    );
                },
                success: function(data) {
                    if (data.status == 1) {
                        Swal.fire({
                            title: 'Success',
                            text: data.msg,
                            icon: 'success',
                            padding: '2em'
                        })
                    } else if (data.status == 2) {
                        Swal.fire({
                            title: 'Error',
                            text: data.msg,
                            icon: 'error',
                            padding: '2em'
                        })
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.msg,
                            icon: 'error',
                            padding: '2em'
                        })
                    }
                },
            });
        }

        startTimer();
    </script>

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')

</body>

</html>
