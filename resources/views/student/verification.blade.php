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
            <div class="">
                <!-- Register -->
                <div class="card">
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center" style="margin-bottom: 2.5rem">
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
                        <h4 class="mb-2">Verify Your Phone Number</h4>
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
                            <div>
                                <button class="mt-1 btn btn-primary d-grid w-30" id="submit">Verify</button>
                                <div style="display: flex">
                                    <button class="mt-1 btn btn-primary d-grid w-30" id="resendButton"
                                        onclick="resend()" disabled>Resend</button>
                                    <span id="timer"></span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /Register -->
            </div>
        </div>
    </div>

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    @include('student.includes.scripts')
    <!-- END GLOBAL MANDATORY SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script defer src="https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js"></script>

    <script>
        $(function() {
            const code = document.querySelector("#code");
            const submit = document.querySelector("#submit");

            $('#code').on("input", function() {
                if (code.value.length > code.maxLength) code.value = code.value.slice(0, code.maxLength);
            });
        })
    </script>

    <script>
        let seconds = 60;
        let timer;

        function startTimer() {
            timer = setInterval(function() {
                document.getElementById('timer').innerText = seconds + 's';
                seconds--;

                if (seconds < 0) {
                    clearInterval(timer);
                    document.getElementById('resendButton').disabled = false;
                    document.getElementById('timer').innerText = '';
                }
            }, 1000);
        }

        function resend() {
            // Call your Laravel controller function here
            // You can use Axios or fetch to make an AJAX request to the controller

            // Example using fetch:
            $.ajax({
                url: "{{ route('student.resend') }}",
                type: 'get',

                beforeSend: function() {
                    $(this).html(
                        `<div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div>`
                    );
                },
                success: function(data) {
                    if (data.status == '1') {
                        alert(data.msg)
                    } else {
                        alert('Wrong')
                    }
                }

            });

            // Reset the timer
            seconds = 60;
            document.getElementById('resendButton').disabled = true;
            startTimer();
        }

        // Start the timer when the page loads
        startTimer();
    </script>

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')

</body>

</html>
