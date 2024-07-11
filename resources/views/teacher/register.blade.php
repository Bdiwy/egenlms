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
            <div class="col-md-12">
                <!-- Register -->
                <div class="card">
                    <div class="card-body">
                        @if (isset($message))
                            <div class="alert alert-success">
                                {{ $message }}
                            </div>
                        @endif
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
                        <form id="formAuthentication" class="mb-3" action="{{ route('registerTeacher') }}"
                            method="POST">
                            @csrf
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div>
                                            <h4 class="fw-bolder text-dark">Main information</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <label class="fw-bolder col-12">Teacher name<b
                                                    class="text-danger">*</b></label>
                                            <div class="mb-10 fv-row col-6">
                                                <input id="first_name" placeholder="First name" class="form-control"
                                                    name="first_name" type="text">
                                            </div>
                                            <div class="mb-10 fv-row col-6">
                                                <input id="l_name" placeholder="Last name" class="form-control"
                                                    name="last_name" type="text">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="fw-bolder mt-3">Email<b class="text-danger">*</b></label>
                                                <input id="email" placeholder="Email" class="form-control"
                                                    name="email" type="email">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="fw-bolder mt-3">Password<b
                                                        class="text-danger">*</b></label>
                                                <input id="password" placeholder="Password" class="form-control"
                                                    name="password" type="password" value="">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bolder ">Username to login<b class="text-danger">*</b></label>
                                        <input id="user_name" placeholder="Username" class="form-control"
                                            name="user_name" type="text">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="fw-bolder mt-3">Main Phone<b
                                                        class="text-danger">*</b></label>
                                                <input id="phone" placeholder="Phone" class="form-control"
                                                    name="phone" type="number">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="fw-bolder mt-3">Alt-Phone
                                                </label><small>[optional]</small>
                                                <input id="altphone" placeholder="Alternative Phone"
                                                    class="form-control" name="alt_phone" type="number">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bolder mt-3">Teacher age</label><small> [optional]</small>
                                        <input id="age" placeholder="Age" class="form-control" name="age"
                                            type="number">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bolder mt-3">Teacher gender</label><small> [optional]</small>
                                        <select name="gender" id="gender" class="form-select"
                                            data-mce-placeholder="Select gender" data-control="select2"
                                            data-hide-search="true" data-placeholder="Choose gender">
                                            <option disabled="" selected="">Choose gender</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>
                                    </div>
                                    <hr class="col-12 mt-3">
                                    <div class="col-12">

                                        <div class="col-md-6">
                                            <h4 class="fw-bolder text-dark">Location information</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-10 fv-row">
                                            <label class="fw-bolder" for="country_select">Teacher Country<b
                                                    class="text-danger">*</b></label>
                                            <select name="country" id="country_select"
                                                class="form-select form-select-solid {{ $errors->has('country') ? ' is-invalid' : null }}"
                                                required data-token="{{ csrf_token() }}" data-control="select2"
                                                data-hide-search="true" data-placeholder="Choose country">
                                                <option disabled selected>Choose country</option>
                                                @foreach ($countries as $country)
                                                    <option @if (isset($item) && $item->country == $country->id) selected @endif
                                                        value="{{ $country->id }}">{{ $country->name }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-10 fv-row">
                                            <label class="fw-bolder" for="city_select">Teacher city<b
                                                    class="text-danger">*</b></label>
                                            <select name="city" id="city_select" required
                                                class="form-select form-select-solid {{ $errors->has('city') ? ' is-invalid' : null }}"
                                                data-control="select2" data-hide-search="true"
                                                data-placeholder="Choose city">
                                                <option disabled selected>Choose country first</option>
                                                @if (isset($item))
                                                    <option selected value="{{ $item->city }}">
                                                        {{ App\Models\City::where('id', $item->city)->first()->name }}
                                                    </option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-0 fv-row">
                                            <label class="fw-bolder mt-3">Timezone<b
                                                    class="text-danger">*</b></label><small> (From UTC)</small>
                                            <select name="timezone" id="timezone_select"
                                                data-token="{{ csrf_token() }}" required
                                                class="{{ $errors->has('timezone') ? ' is-invalid' : null }} form-select form-select-solid"
                                                data-control="select2" data-hide-search="true"
                                                data-placeholder="Choose city">
                                                <option disabled selected>Choose country first</option>
                                                @if (isset($item))
                                                    <option selected value="{{ $item->timezone }}">
                                                        {{ $item->timezone }}</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-0 fv-row">
                                            {!! Form::text('timezone_diff', null, [
                                                'id' => 'timezone_diff',
                                                'placeholder' => 'Time difference',
                                                'readonly',
                                                'class' => 'form-control' . ($errors->has('timezone_diff') ? ' is-invalid' : null),
                                                'hidden',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="countryCode" id="hiddenCountryCode">
                            <div class="d-flex justif-content-inline mt-4">
                                <button type="submit" class="btn btn-primary mt-4 sbmit_btn">Submit</button>
                                <input type="hidden" id="recaptchaToken" name="recaptcha_response">


                            </div>
                        </form>

                        <!-- Include necessary scripts and stylesheets for select2 and other features -->


                        <!-- Include necessary scripts and stylesheets for select2 and other features -->


                        <p class="text-center">
                            <span>Have account?</span>
                            <a href="{{ route('teacher.login.form') }}">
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

                    $("#hiddenCountryCode").val(countryData.dialCode);

                } else {
                    alert("Please Add a Valid Phone Number")
                }

            });
        })
    </script>
    <script>
        $('#country_select').on('change', function(e) {
            e.preventDefault();
            var country_id = $(this).val();
            var token = $(this).data('token');

            $.ajax({
                url: link + '/teacher/get-country-data',
                method: 'post',
                data: {
                    "_token": token,
                    "id": country_id,
                },
                beforeSend: function() {},
                success: function(data) {
                    if (data.status == '1') {
                        $('#timezone_select').html('').append(data.msg[1]);
                        $('#city_select').html('').append(data.msg[0]);
                        $('#state_id').html('').append(data.msg[2]);
                    }
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.error('Error:', errorThrown);
                }
            });
        });
        $('#timezone_select').on('change', function(e) {
            e.preventDefault();
            var timezone = $(this).val();
            var token = $(this).data('token');
            $.ajax({
                url: link + '/teacher/get-timezone',
                method: 'post',
                data: {
                    "_token": token,
                    "id": timezone,
                },

                beforeSend: function() {
                    // $('#backData').html('<div class="loader"></div>');
                },
                success: function(data) {
                    $('#timezone_diff').val(data);
                },

            })

        })
    </script>


    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')

</body>

</html>
