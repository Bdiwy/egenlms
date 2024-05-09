<!DOCTYPE html>

<html lang="en" class="layout-navbar-fixed dark-style layout-menu-fixed sf-js-enabled layout-menu-collapsed"  dir="ltr" data-theme="theme-default"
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

    @include('teacher.includes.styles')
    @yield('styles')
<style>
            .table th {
    font-weight: bold;
}
    </style>
    <script>
        var link = "{{ url('/') }}";
    </script>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Menu -->
            @include('teacher.includes.sidemenu')
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">

                <!--  BEGIN NAVBAR  -->
                @include('teacher.includes.navbar')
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

                                            {{ $alert }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                aria-label="Close"></button>
                                        </div>
                                    @endforeach
                                @endif
                                @if (\Session::has('success'))
                                    <div class="alert alert-success alert-dismissible" role="alert">
                                        {{ \Session::get('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                            </div>

@php
use App\Models\Advertis;
    $id_teacher =Auth::guard('teacher')->user()->id;
        $arr_teacher = [];
        $categories = Advertis::get();
        foreach ($categories as $entr) {
            $teachersArray = json_decode($entr->close_teacher);
            if (is_array($teachersArray) && in_array($id_teacher, $teachersArray)) {
                $arr_teacher[] = $entr->id; // Store IDs of closed advertisements
            }
        }
        $categor = Advertis::whereNotIn('id', $arr_teacher)
        ->get();
        $teachers = [];
        foreach ($categor as $entry) {
            $teachersArray = json_decode($entry->teachers);
            if (is_array($teachersArray) && in_array($id_teacher, $teachersArray)) {
                $teachers[] = $entry;
            }
        }
@endphp
{{--  --}}
<div class="col-12">


@foreach ($teachers as $student)
@if ($student->type == 1)
    <div class="alert alert-primary alert-dismissible fade show position-relative">
        <span>
            <i class="menu-icon fa-solid fa-bullhorn"></i>
            Advertisement
        </span>
        <form method="POST"
            action="{{ route('teacher.delet_adverts', $student->id) }}">
            @csrf
            @method('DELETE')
            <button style=" position: absolute;
            top: 7px;
            right: 7px;
             "
            class="btn-label-danger btn rounded" type="submit"><i class="fa-solid fa-xmark me-1"></i></button>
        </form>
        <br>
        <span>{{ $student->message }}</span>
    </div>
@else
    <div class="alert alert-secondary  alert-dismissible fade show">
        <span style=""> <i class="menu-icon fa-solid fa-bullhorn"></i>
            Notification</span>
        <form method="POST"
            action="{{ route('teacher.delet_adverts', $student->id) }}">
            @csrf
            @method('DELETE')
            <button style=" position: absolute;
            top: 7px;
            right: 7px;
             "
            class="btn-label-danger btn rounded" type="submit"><i class="fa-solid fa-xmark me-1"></i></button>
        </form>
        <br> {{ $student->message }} <br>
    </div>
@endif
@endforeach

</div>

                            @yield('content')
                        </div>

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
    <!-- Modal -->
    <div class="modal fade" id="shortcutsNavModal" tabindex="-1" aria-labelledby="shortcutsNavModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('teacher.shortcuts') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="shortcutsNavModalLabel">Add custom shortcuts</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label for="">Title</label>
                        <input type="text" name="shortcut_title" placeholder="Title" class=" mb-3 form-control">
                        <label for="">Link</label>
                        <input type="text" name="shortcut_link" placeholder="{{ route('teacher.library') }}"
                            class=" mb-3 form-control">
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
    @include('teacher.includes.scripts')
    <!-- END GLOBAL MANDATORY SCRIPTS -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    @yield('scripts')

</body>

</html>
