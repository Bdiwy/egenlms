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

<div class="" >
    <div class="d-flex justify-content-center" style="margin-top:100px;height: 100vh;">
        <div class="text-center" style="min-width: 50%">
            <i class="fa-regular fa-circle-check text-success" style="font-size: 100px"></i>
            <h1 class="mt-4">Payment successfully</h1>
            <p>Thank you for your payment! Your transaction was successful, and we appreciate your business. If you have any questions or need assistance,<br> feel free to reach out. We look forward to serving you again. Have a great day!</p>
            <a href="{{route('student.home')}}" class="btn btn-label-primary btn-lg mt-4"><i class="me-1 fa-solid fa-house"></i> Go Home</a>
        </div>
    </div>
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



</body>

</html>
