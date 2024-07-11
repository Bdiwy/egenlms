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
                        <div id="form">
                        </div>
                        <h4 class="mb-2">Welcome to {{ $system_details->company_name }}! 👋</h4>
                        <p class="mb-4">Please enter a valid and pre-registered email address</p>
                        <form id="formAuthentication" class="mb-3" action="{{ route('student.forgotPassword') }}"
                            method="POST">
                            @if (Session::has('danger'))
                                <div class="alert alert-danger mb-3" style="font-weight: bold">
                                    {{ Session::get('danger') }}
                                </div>
                            @endif
                            @csrf
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control" id="email" name="email"
                                        placeholder="student@egensolve.com" required value="{{ old('email') }}" />
                                </div>
                            </div>

                            @error('register-error')
                                <div class="mt-2">Error</div>
                            @enderror
                                <input type="hidden" id="recaptchaToken" name="recaptcha_response">

                                <button class="mt-4 btn btn-primary d-grid w-100" id="submit">Submit</button>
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
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js?render={{env('RECAPTCHA_SITE_KEY')}}"></script>

    <script>
        grecaptcha.ready(function() {
            document.getElementById('login-form').addEventListener('submit', function(event) {
                event.preventDefault();
                grecaptcha.execute('{{ env('RECAPTCHA_SITE_KEY') }}', {action: 'login'}).then(function(token) {
                    document.getElementById('recaptchaToken').value = token;
                    document.getElementById('login-form').submit();
                });
            });
        });
    </script>
    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')

</body>

</html>
