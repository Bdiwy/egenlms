<!DOCTYPE html>
<html
    lang="en"
    class="light-style layout-navbar-fixed layout-menu-fixed"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="{{asset('storage/assets').'/'}}"
    data-template="vertical-menu-template-free"
    >
<head>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>


    <title>LMS| Dashboard</title>

    <meta name="description" content="" />

    <!-- Favicon -->
{{--    <link rel="icon" type="image/x-icon" href="{{asset('storage/assets/img/favicon/favicon.ico')}}" />--}}

    @include('management.includes.styles')
    
    <script>
        var link = "{{url('/')}}";
    </script>
    @yield('styles')
    <style>
        .swal2-backdrop-show {
            z-index: 99999 !important;
        }
    </style>
</head>

<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        <!-- Menu -->
        @include('management.includes.sidemenu')
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">

            <!--  BEGIN NAVBAR  -->
            @include('management.includes.navbar')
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
                                @foreach((array) Session::get('danger') as $alert)
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                
                                {!! $alert !!}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                                @endforeach
                            @endif
                            @if (\Session::has('success'))
                            <div class="alert alert-success alert-dismissible" role="alert">
                                {!! \Session::get('success') !!}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif
                        </div>
                        @yield('content')
                    </div>

                </div>
                <!-- / Content -->

                <!-- Footer -->
                @include('management.includes.footer')
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>
</div>
<!-- / Layout wrapper -->


<!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
@include('management.includes.scripts')
<!-- END GLOBAL MANDATORY SCRIPTS -->

<!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
@yield('scripts')

</body>
</html>


