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

    <script>
        var link = "{{ url('/') }}";
    </script>
    <style>
        .swal2-backdrop-show {
            z-index: 99999 !important;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner" style="max-width: 450px;">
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
                        <p class="mb-4">Please sign-in to your account and start the adventure</p>

                        <form method="POST" class="mb-3" action="{{ route('student.login') }}" id="login-form">
                            @csrf
                            @if (Session::has('danger'))
                                <div class="alert alert-danger mb-3" style="font-weight: bold">
                                    {{ Session::get('danger') }}
                                </div>
                            @endif
                            @if (Session::has('success'))
                                <div class="alert alert-success mb-3" style="font-weight: bold">
                                    {{ Session::get('success') }}
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label">Email or username</label>
                                <input class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter your email or username" type="text" name="email"
                                    autocomplete="off" value="{{ old('email') }}" />
                            </div>

                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="password">Password</label>
                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password"
                                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                        aria-describedby="password" autocomplete />
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-group form-check">
                                    <input type="checkbox"
                                           class="form-check-input"
                                           name="remember"
                                           id="remember">
                                    <label class="form-check-label"
                                           for="remember">Remeber me</label>
                                </div>
                            </div>
                            <input type="hidden" id="recaptchaToken" name="recaptcha_response">
                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" type="submit" id="sign-in">Sign
                                    in</button>
                            </div>




                        </form>

                        <p class="text-center">
                            <span>New on our platform?</span>
                            <a href="{{ route('student.register.form') }}">
                                <span>Create an account</span>
                            </a>
                        </p>
                        <p class="text-center">
                            <span>Forgot Password?</span>
                            <a href="{{ route('student.forgotPasswordForm') }}">
                                <span>Reset it!</span>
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

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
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
    @yield('scripts')

</body>

</html>
