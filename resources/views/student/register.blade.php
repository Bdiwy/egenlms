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
            <div class="authentication-inner">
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
                        <h4 class="mb-2">Welcome to {{ $companyName ?? 'LMS' }}! 👋</h4>
                        <p class="mb-4 ">Please sign-up to your account and start the adventure</p>
                        <form id="formAuthentication" class="mb-3" action="{{ route('student.register') }}"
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
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="firstname" class="form-label">First name</label>
                                        <input type="text" id="firstname" class="form-control" name="first_name"
                                            placeholder="First name" autofocus required
                                            value="{{ old('first_name') }}" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lastname" class="form-label">Last name</label>
                                        <input type="text" class="form-control" id="lastname" name="last_name"
                                            placeholder="Last name"required value="{{ old('last_name') }}" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Whatsapp Number</label>
                                    <input type="number" class="form-control" id="phone" name="phone"
                                        placeholder="xxxxxxxxxx" required value="{{ old('phone') }}" />
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="email" name="email"
                                    placeholder="Your Email" required value="{{ old('email') }}" />
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password"
                                        autocomplete="on"
                                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                        aria-describedby="password" required />
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>


                            @error('register-error')
                                <div class="mt-2">Error</div>
                            @enderror
                            <div class="g-recaptcha mb-3 ms-5" data-sitekey="6Lfxd00pAAAAAAfqQmsGkI26-SxI0GhtQTNFL255">
                            </div>

                            <button class="mt-4 btn btn-primary d-grid w-100" id="submit">Sign up</button>

                            <input type="hidden" name="countryCode" id="hiddenCountryCode">

                        </form>

                        <p class="text-center">
                            <span>Have account?</span>
                            <a href="{{ route('student.login.form') }}">
                                <span>Login to account</span>
                            </a>
                        </p>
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
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <script>
        $(function() {
            const input = document.querySelector("#phone");
            const submit = document.querySelector("#submit");
            const iti = window.intlTelInput(input, {
                separateDialCode: true,
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
            });

            $('#formAuthentication').on("submit", function() {
                if (input.value.trim() != "") {
                    const number = iti.getNumber();
                    const countryData = iti.getSelectedCountryData();

                    const isPossible = iti.isPossibleNumber();

                    if (!isPossible) {
                        Swal.fire({
                            title: 'Error',
                            text: "Please Add a Valid Phone Number",
                            icon: 'error',
                            padding: '2em'
                        })
                        return false
                    } else {
                        $("#hiddenCountryCode").val(countryData.dialCode);
                        // if ()
                    }

                } else {
                    Swal.fire({
                        title: 'Error',
                        text: "Please Add a Valid Phone Number",
                        icon: 'error',
                        padding: '2em'
                    })
                }

            });
        })
    </script>

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')

</body>

</html>
