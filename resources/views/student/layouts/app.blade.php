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

    @include('student.includes.styles')
    <script>
        var link = "{{ url('/') }}";
    </script>
    @yield('styles')
    <style>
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
            @include('student.includes.sidemenu')
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">

                <!--  BEGIN NAVBAR  -->
                @include('student.includes.navbar')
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
                                $id_student = auth('student')->user()->id;
                                // Retrieve advertisements closed by the student
                                $arr_stuy = [];
                                $categor = Advertis::get();
                                foreach ($categor as $entr) {
                                    $studentsArray = json_decode($entr->close_student);
                                    if (is_array($studentsArray) && in_array($id_student, $studentsArray)) {
                                        $arr_stuy[] = $entr->id; // Store IDs of closed advertisements
                                    }
                                }
                                $categories = Advertis::whereNotIn('id', $arr_stuy)->get();
                                $students = [];
                                foreach ($categories as $entry) {
                                    $studentsArray = json_decode($entry->students);
                                    if (is_array($studentsArray) && in_array($id_student, $studentsArray)) {
                                        $students[] = $entry;
                                    }
                                }
                            @endphp
                            @foreach ($students as $student)
                                @if ($student->type == 1)
                                    <div class="alert alert-primary alert-dismissible fade show position-relative">
                                        <span>
                                            <i class="menu-icon fa-solid fa-bullhorn"></i>
                                            Advertisement
                                        </span>
                                        <form method="POST"
                                            action="{{ route('student.delet_adverts', $student->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                style=" position: absolute;
                                            top: 20px;
                                            right: 20px;
                                            margin-top: -0.5rem;
                                            margin-right: -0.5rem; "
                                                class="btn btn-danger btn-dismiss" type="submit">Dismiss</button>
                                        </form>
                                        <br>
                                        <span>{{ $student->message }}</span>
                                    </div>
                                @else
                                    <div class="alert alert-secondary  alert-dismissible fade show">
                                        <span style=""> <i class="menu-icon fa-solid fa-bullhorn"></i>
                                            Notification</span>
                                        <form method="POST"
                                            action="{{ route('student.delet_adverts', $student->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                style=" position: absolute;
                                            top: 20px;
                                            right: 20px;
                                            margin-top: -0.5rem;
                                            margin-right: -0.5rem; "
                                                class="btn btn-danger" type="submit">Dismiss</button>
                                        </form>
                                        <br> {{ $student->message }} <br>
                                    </div>
                                @endif
                            @endforeach
                            @yield('content')
                        </div>
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
{{--                    @include('student.includes.footer')--}}
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->


    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    @include('student.includes.scripts')
    <!-- END GLOBAL MANDATORY SCRIPTS -->


    @yield('scripts')
</body>

</html>
