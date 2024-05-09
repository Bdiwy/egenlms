<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ asset('storage/assets') . '/' }}" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />


    @php
        $system_details = system_details();
    @endphp

    <title>{{ $system_details->company_name }}| Dashboard</title>

    <meta name="description" content="dsas" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $system_details->logo) }}" />

    @include('management.includes.styles')

    <script>
        var link = "{{ url('/') }}";
    </script>
    @yield('styles')
    <style>
        .swal2-backdrop-show {
            z-index: 99999 !important;
        }
        .table th {
    font-weight: bold;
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
                                    @foreach ((array) Session::get('danger') as $alert)
                                        <div class="alert alert-danger alert-dismissible" role="alert">

                                            {!! $alert !!}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                aria-label="Close"></button>
                                        </div>
                                    @endforeach
                                @endif
                                @if (\Session::has('success'))
                                    <div class="alert alert-success alert-dismissible" role="alert">
                                        {!! \Session::get('success') !!}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                @if (Auth::user()->ownerstatus == '0' and Auth::user()->hasRole('owner'))
                                    <div class="alert alert-info alert-dismissible" role="alert">

                                        Your login information still default information
                                        <a href="{{ route('management.ownerchange', Auth::user()->id) }}"> click
                                            here</a>
                                        to change it please
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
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
    <div class="modal fade" id="shortcutsNavModal" tabindex="-1" aria-labelledby="shortcutsNavModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('management.shortcuts') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="shortcutsNavModalLabel">Add custom shortcuts</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label for="">Title</label>
                        <input type="text" name="shortcut_title" placeholder="Title" class=" mb-3 form-control">
                        <label for="">Link</label>
                        <input type="text" name="shortcut_link"
                            placeholder="{{ route('management.families.create') }}" class=" mb-3 form-control">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    @include('management.includes.scripts')
    <!-- END GLOBAL MANDATORY SCRIPTS -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')

</body>
<script>
    function validateSearchForm() {
        var queryInput = document.getElementsByName('query')[0];

        if (queryInput.value.trim() === '') {
            return false; // Prevent form submission
        }

        return true; // Allow form submission
    }
</script>

</html>
