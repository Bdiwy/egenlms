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


    <title> Dashboard</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $system_details->logo) }}" />

    @include('teacher.includes.styles')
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
                        <h4 class="mb-2">Password Reset</h4>
                        <p class="mb-4">Enter your new password and confirm it
                        </p>

                        <form id="form" class="mb-3" action="{{ route('teacher.updatePassword') }}"
                            method="POST">
                            @if (Session::has('danger'))
                                <div class="alert alert-danger mb-3" style="font-weight: bold">
                                    {{ Session::get('danger') }}
                                </div>
                            @endif
                            @csrf
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="password" class="form-label">New Password</label>
                                    <input type="text" class="form-control" id="password" name="password"
                                        placeholder="Password" maxlength="6" required />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="code" class="form-label">Confirm Password</label>
                                    <input type="text" class="form-control" id="confirm-password"
                                        name="confirm-password" placeholder="Confirm Password" maxlength="6"
                                        required />
                                </div>
                            </div>
                            <button class="mt-4 btn btn-primary d-grid w-100" id="submit">Submit</button>
                        </form>
                    </div>
                </div>
                <!-- /Verification -->
            </div>
        </div>
    </div>

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    @include('teacher.includes.scripts')
    <!-- END GLOBAL MANDATORY SCRIPTS -->
    <script>
        $("#submit").on("click", function(e) {
            e.preventDefault();
            console.log("asdasdsa");
            //$("#form").submit();
        });
    </script>
    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')

</body>

</html>
