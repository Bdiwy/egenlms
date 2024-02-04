<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ asset('storage/assets') . '/' }}" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />


    <meta name="description" content="" />
    @php
        $system_details = system_details();
        $companyName = $system_details->company_name;
    @endphp
    <title>{{ $companyName }}| Dashboard</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $system_details->logo) }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
    @include('teacher.includes.styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-auth.css') }}">
</head>

<body>
    <!-- Content -->

    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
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
                                    class="app-brand-text demo text-body fw-bolder text-uppercase">{{ $system_details->company_name }}</span>
                            </a>
                        </div>
                        <!-- /Logo -->
                        <h4 class="mb-2">Welcome to {{ $system_details->company_name }}! 👋</h4>
                        <p class="mb-4">Please enter a valid and pre-registered phone number</p>

                        <form method="POST" class="mb-3" action="{{ route('teacher.updatePassword') }}">
                            @csrf
                            @if (Session::has('danger'))
                                <div class="alert alert-danger mb-3" style="font-weight: bold">
                                    {{ Session::get('danger') }}
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="number" class="form-control" id="phone" name="phone"
                                    placeholder="xxxxxxxxxx" required value="{{ old('phone') }}" />
                            </div>

                            <div class="g-recaptcha mb-3 ms-3" data-sitekey="6Lfxd00pAAAAAAfqQmsGkI26-SxI0GhtQTNFL255">
                            </div>

                            <input type="hidden" name="countryCode" id="hiddenCountryCode">

                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" type="submit">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /Register -->
            </div>
        </div>
    </div>

    <!-- / Content -->


    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    @include('teacher.includes.scripts')
    <!-- END GLOBAL MANDATORY SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>

    <script>
        const input = document.querySelector("#phone");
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
    </script>

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    @yield('scripts')
</body>

</html>
