@php
    $headers = [
        $resource['action'] => '#',
    ];
    
@endphp
@extends('management.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/page-profile.css') }}">


    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/animate-css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@section('content')
    <div class="mb-4">
        @include('management.components.header')
    </div>

    <div class="content-wrapper">
        <!-- Header -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="user-profile-header-banner">
                        <img src="{{ asset('storage/assets/img/pages/profile-banner.png') }}" alt="Banner image"
                            class="rounded-top" />
                    </div>
                    <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                        <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                            <img src="{{ $data->parent->image }}" alt="user image " style="border-color:transparent"
                                class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" />
                        </div>
                        <div class="flex-grow-1 mt-3 mt-sm-5">
                            <div
                                class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                                <div class="user-profile-info">
                                    <h4 class="mb-0">{{ $data->name}} <span> <a href="{{route('management.families.show',$data->parent_id)}}" target="_blank">{{ (parent_name($data->parent_id))}}</a> </span></h4>
                                    
                                    <p>
                                        @if ($data->status == 'Active')
                                            <small class="badge bg-label-success">{{ $data->status }}</small>
                                        @elseif($data->status == 'Suspended')
                                            <small class="badge bg-label-dark">{{ $data->status }}</small>
                                        @elseif($data->status != null)
                                            <small class="badge bg-label-dark">{{ $data->status }}</small>
                                        @else
                                            <small class="badge bg-label-warning">Not Defined</small>
                                        @endif
                                    </p>
                                </div>
                                <div class="group">
                                    <div class="btn-group">
                                        <a href="{{ route('management.trials.create', $data->id) }}" type="button"
                                            class="btn btn-label-primary">Add Trial</a>
                                        <a href="{{ route('management.members.member_courses.create', [$data->parent_id, $data->id]) }}"
                                            type="button" class="btn btn-label-primary">Add Course</a>
                                        <a href="{{ route('management.members.member_courses.create', [$data->parent_id, $data->id]) }}"
                                            type="button" class="btn btn-label-primary">Search Teacher</a>
                                        <a href="{{ route('management.members.edit', [$data->parent_id, $data->id]) }}"
                                            type="button" class="btn btn-label-primary">Edit Profile</a>
                                        {{-- </div>
                                <div class="btn-group"> --}}
                                        <button type="button"
                                            class="btn btn-label-primary btn-icon rounded-right-pill dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                class="bx bx-dots-vertical-rounded"></i></button>
                                        <ul class="dropdown-menu dropdown-menu-end" style="">
                                            @if ($data->status == 'Active')
                                                <li>
                                                    <a href="{{ route('management.student.deactivate', $data->id) }}"
                                                        class="dropdown-item deactivateStud"><i class="bx bx-user-x"></i>
                                                        Deactivate</a>
                                                </li>
                                            @elseif($data->status == 'Deactive')
                                                <li>
                                                    <a href="{{ route('management.student.activate', $data->id) }}"
                                                        class="dropdown-item activateStud"><i
                                                            class='bx bx-user-check '></i>Activate</a>
                                                </li>
                                            @else
                                                <li>
                                                    <a href="{{ route('management.student.activate', $data->id) }}"
                                                        class="dropdown-item activateStud"><i
                                                            class='bx bx-user-check '></i>Activate</a>
                                                </li>
                                            @endif


                                            <li>
                                                <a href="{{ route('management.members.suspend', [$data->parent_id, $data->id]) }}"
                                                    class="dropdown-item"><i class="bx bx-error-circle"></i> Suspend</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>List of Trials</h5>

            </div>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date&Time <span class="badge bg-label-primary">student time</span> </th>
                                <th>Student Name</th>
                                <th>Teacher Name</th>
                                <th>Course Name/Dur</th>
                                <th>Status</th>
                                <th>History</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($trials as $item)
                                <tr>
                                    <td>
                                        {{ date('d M o ', strtotime($item->student_date)) }}
                                        {{ date('h:i A', strtotime($item->student_time)) }}
                                    </td>
                                    <td>{{ student_name($item->student_id) }}</td>
                                    <td>{{ teacher_name($item->teacher_id) }}</td>
                                    <td>{{ course_name($item->active_course_id) }} ({{ $item->duration }} m)</td>
                                    <td>{!! getStatusBadge($item->status) !!}</td>
                                    <td> <a href="{{ route('management.ClassHistory', $item->id) }}">View</a> </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>



    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>List of Courses</h5>

            </div>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Start Date</th>
                                <th>Student Name</th>
                                <th>Teacher Name</th>
                                <th>Course Name/SER</th>
                                <th>Subscription</th>
                                <th>Courses Status</th>
                                <th>Certificates</th>
                                <th>History</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($data->courses as $item)
                                <tr>
                                    <td>{{ $item->start_date }}</td>
                                    <td>{{ $data->name }}</td>
                                    <td> <a href="{{ route('management.teachers.show', $item->teacher_id) }}"
                                            target="_blank">{{ teacher_name($item->teacher_id) }}</a></td>
                                    <td><a type="button" data-bs-toggle="modal" id="modalTop-{{ $item->id }}"
                                            data-bs-target="#modalTop"> {{ course_name($item->course_id) }}</a>
                                        <p><small>({{$item->serial}})</small></p>
                                    </td>
                                    <td><span class="badge bg-label-primary">{{ $item->total_hours }}H</span> </td>
                                    <td>
                                        @if ($item->status == '0')
                                            <span class="badge bg-label-danger">Inactive</span>
                                        @elseif($item->status == '1')
                                            <span class="badge bg-label-primary">Active</span>
                                        @elseif($item->status == '2')
                                            <span class="badge bg-label-warning">Active&Unpaid</span>
                                        @elseif($item->status == '3')
                                            <span class="badge bg-label-danger">Suspended</span>
                                        @elseif($item->status == '4')
                                            <span class="badge bg-label-danger">Indebted</span>
                                        @elseif($item->status == '5')
                                            <span class="badge bg-label-success">Completed</span>
                                        @endif
                                    </td>
                                    <td><a href="#" type="button" class="badge bg-label-primary">
                                            <p class="mb-0">20</p>
                                        </a>
                                        <a href="#" type="button" class="ms-4 badge bg-label-primary"><i
                                                class="fa-solid fa-plus fa-lg"></i></a>
                                    </td>

                                    <td><a href="{{ route('management.CourseHistory', $item->id) }}"
                                            target="_blank">View</a></td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button"
                                                class="btn btn-label-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a href="{{ route('management.members.member_courses.create_new_copy', [$item->parent_id, $item->family_member_id, $item->id]) }} "
                                                        class="dropdown-item"><i class='bx bx-copy'></i>
                                                        Copy Course Data</a>
                                                </li>
                                                <li>
                                                    <a href="#" class="dropdown-item"><i class='bx bx-plus'></i>
                                                        Add Free Classes</a>
                                                </li>
                                                @if ($item->status == '0')
                                                    <li>
                                                        <a href="{{ route('management.members.member_courses.activeunpaid', $item->id) }}"
                                                            class="dropdown-item"><i class='bx bx-check'></i>
                                                            Mark as Active & Unpaid</a>
                                                    </li>
                                                @endif

                                                @if ($item->status == '2')
                                                <li>
                                                        <a href="{{ route('management.members.member_courses.active', $item->id) }}"
                                                            class="dropdown-item"><i class='bx bx-check'></i>
                                                            Mark as Active & Paid</a>
                                                    </li>
                                                @endif


                                                
                                                @if ($item->status == '1')
                                                <li>
                                                        <a href="{{ route('management.members.member_courses.completed', $item->id) }}"
                                                            class="dropdown-item"><i class='bx bx-check'></i>
                                                            Mark as Completed</a>
                                                    </li>
                                                @endif

                                                <li>
                                                    <a href="{{ route('management.members.member_courses.edit', [$item->parent_id, $item->family_member_id, $item->id]) }}"
                                                        class="dropdown-item"><i class="bx bx-edit-alt me-1"></i>
                                                        Edit</a>
                                                </li>
                                                <li>
                                                    <form
                                                        action="{{ route('management.members.member_courses.destroy', [$item->parent_id, $item->family_member_id, $item->id]) }}"
                                                        style="display: inline-block" method="POST">
                                                        <a href="#" class="DeleteStud dropdown-item">
                                                            @csrf
                                                            @method('DELETE')
                                                            <i class="fa-regular fa-trash-can"></i>
                                                            Delete
                                                        </a>
                                                    </form>
                                                    {{-- <a href="{{   }}" class="dropdown-item DeleteStud"><i class="bx bx-x"></i>
                                                    Delete</a> --}}
                                                </li>


                                            </div>

                                        </div>
                </div>
                </td>
                </tr>
                @endforeach
                </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>









    <!-- Modal -->

    <div class="modal fade" id="schedule-popup" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTopTitle"><span class="badge bg-label-primary">Student
                            Timetable</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        onclick="closePopup()"></button>
                </div>
                <div class="modal-body">

                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Week Days</th>
                                    <th>Time</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0" id="schedule-body">
                    </div>

                </div>
                </tbody>
                </table>

        </div>


    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" onclick="closePopup()" data-bs-dismiss="modal">
            Close
        </button>


    </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('storage/assets/js/ui-modals.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('storage/assets/js/config.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2') }}"></script>

    <script>
        // const button = document.getElementById('kt_docs_sweetalert_html');
        $('.activateStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Activate</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Activate!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });


        $('.deactivateStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Deactive</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Deactive!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });

        $('.DeleteStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Delete</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    </script>

    <script>
        $(document).find("a[id^='modalTop-']").on('click', function(event) {

            var num = this.id.split('-')[1];
            // console.log('offer-popup');
            let body = document.getElementById("schedule-body");
            body.innerHTML = '';
            console.log(num);
            document.querySelector("#schedule-popup").classList.add('show');
            // getElementsByTagName
            document.body.style.overflow = "hidden";
            document.querySelector("#schedule-popup").style.display = "block";
            //     background-color: rgb(5,2,1,0.7);
            document.querySelector("#schedule-popup").style.backgroundColor = "rgb(5,2,1,0.7)";
            document.querySelector("#schedule-popup").setAttribute("role", "dialog");
            document.querySelector("#schedule-popup").setAttribute("aria-modal", "true");
            document.querySelector("#schedule-popup").removeAttribute("aria-hidden");

            //    get property offers
            var getCoursesUrl = ("{{ url('/management/get-course-schedule/') }}") + '/' + num;
            $.ajax({
                url: getCoursesUrl,
                type: 'get',
                success: function(data) {
                    console.log(data)

                    allCourseSchedule = data;
                    if (allCourseSchedule.length) {

                        allCourseSchedule.forEach((schedule) => {
                            console.log(schedule);

                            let element = `<tr>
                    <td>
                        ${schedule.value}
                    </td>

                    <td>
                        ${schedule.time} 
                    </td>
                    <td>
                        <span class='badge bg-label-primary'>${schedule.duration} mins</span>
                        </td>



                    </tr>`
                            $("#schedule-body").append(element);
                        });
                    } else {
                        $("#schedule-body").append(
                            '<tr> <td colspan="10" class="text-center" style="font-weight: bold;font-size: x-large;color: red;"> No Schedule Found </td>  </tr>'
                            );
                    }
                    // $('#'+id).click();
                }

            });

        });


        function closePopup() {
            // document.querySelector("#offer-popup").modal('hide');
            document.querySelector("#schedule-popup").classList.remove("show");
            document.querySelector("#schedule-popup").style.display = "none";
            document.body.style.overflow = "auto";
            document.querySelector("#schedule-popup").removeAttribute("role");
            document.querySelector("#schedule-popup").removeAttribute("aria-modal");
            document.querySelector("#schedule-popup").setAttribute("aria-hidden", "true");

        };
    </script>
@endsection
