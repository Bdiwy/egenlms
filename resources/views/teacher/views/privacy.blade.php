<!DOCTYPE html>

<html
    lang="en"
    class="light-style layout-navbar-fixed layout-menu-fixed"
    dir="ltr"
    data-theme="theme-default"
    data-assets-path="{{asset('storage/assets').'/'}}"
    data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8"/>
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>


    @php
        $system_details = system_details();
    @endphp

    <title>{{$system_details->company_name}}| Dashboard</title>

    <meta name="description" content="dsas"/>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset('storage/'.$system_details->logo)}}"/>

    @include('teacher.includes.styles')

</head>

<body>
<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        <!-- Layout container -->

        <!-- Content wrapper -->
        <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="w-100">
                    <!-- Hoverable Table rows -->
                    <div class="card">
                        <h5 class="card-header border-bottom mb-4">{{system_details()->company_name}}'s privacy and
                            policy for teachers</h5>
                        <div class="card-body">
                            {!! system_details()->teacherprivacy !!}
                        </div>
                    </div>
                    <!--/ Hoverable Table rows -->
                </div>
                <!-- / Content -->

                <!-- Footer -->
                @include('teacher.includes.footer')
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
@include('teacher.includes.scripts')
<!-- END GLOBAL MANDATORY SCRIPTS -->

<!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
@yield('scripts')

</body>
</html>


