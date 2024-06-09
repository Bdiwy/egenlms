@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@extends('management.layouts.app')

@section('content')

    <!-- Hoverable Table rows -->
    <div class="col-12">
        <div class="card">
            <div class="d-flex justify-content-between">
                <h5 class="card-header">Course Details</h5>
                <div class="card-header dropdown">
                    <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bx bx-dots-vertical-rounded"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        @if (is_null($data->stop_at))
                            @permission('copy-course')
                            <li>
                                <a href="{{ route('management.members.member_courses.create_new_copy', [$data->parent_id, $data->family_member_id, $data->member_course_id]) }} "
                                   class="dropdown-item"><i class='bx bx-copy'></i>
                                    Copy Course Data</a>
                            </li>
                            @endpermission
                            <li>
                                <a href=""></a>
                                <a href="{{ route('management.CourseHistory', $data->member_course_id) }}"
                                   class="dropdown-item course_status">
                                    <i class='bx bxs-calendar'></i> Show Current Course</a>
                            </li>
                            @permission('edit-course-status')
                            <li>
                                <a href="{{ route('management.members.member_courses.edit', [$data->parent_id, $data->family_member_id, $data->member_course_id]) }}"
                                   class="dropdown-item"><i
                                        class="bx bx-edit-alt me-1"></i>
                                    Edit</a>
                            </li>
                            @endpermission
                        @endif
                        {{-- @permission('delete-course') --}}
                        <li>
                            <form
                                action="{{ route('management.members.member_courses.destroy', [$data->parent_id, $data->family_member_id, $data->member_course_id]) }}"
                                style="" class="deletForm" method="POST">
                                @csrf
                                @method('DELETE')
                                <a href="javascript:" class="dropdown-item deleteStud">
                                    <i class="fa-regular fa-trash-can"></i>
                                    Delete
                                </a>
                            </form>
                        </li>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover table-bordered">
                        <tbody class="table-border-bottom-0">
                        <tr>
                            <th>Student name</th>
                            <td>
                                <a href="{{ route('management.members.show', $data->family_member_id) }}">
                                    {{ student_name($data->family_member_id) }}
                                </a>
                            </td>
                            <th>Parent name</th>
                            <td>
                                <a href="{{ route('management.families.showy', $data->parent_id) }}">
                                    {{ parent_name($data->parent_id) }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Teacher name</th>
                            <td>
                                <a href="{{ route('management.teachers.showy', $data->teacher_id) }}">
                                    {{ teacher_name($data->teacher_id) }}
                                </a>
                            </td>
                            <th>Course name</th>
                            <td>{{ course_name($data->course_id) }}</td>
                        </tr>
                        <tr>
                            <th>Schedual</th>
                            <td><a href="#" class="course_details" data-bs-toggle="modal"
                                   data-id="{{ $data->id }}" data-bs-target="#modalTop">Show timetable</a></td>
                            <th>Price</th>
                            <td colspan="3">{{ $data->price }}</td>
                        </tr>
                        <tr>
                            <th>Total hours</th>
                            <td>{{ $data->total_hours }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <h5 class="card-header">Course Activity</h5>
            <div class="card-body">
                <ul class="timeline">
                    @php
                        $style_of_dots = ['primary', 'success', 'warning', 'info'];
                    @endphp

                    @foreach ($timeline as $index => $timelines)
                        <li class="timeline-item timeline-item-transparent">
                        <span class="timeline-point-wrapper"><span
                                class="timeline-point timeline-point-{{ $style_of_dots[array_rand($style_of_dots)] }}"></span></span>
                            <div class="timeline-event">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="timeline-header mb-1">
                                            <h6 class="mb-0">{{ ucwords($timelines->description) }} </h6>
                                            <small
                                                class="text-muted">{{ Carbon\Carbon::parse($timelines->created_at)->isoFormat('Do MMMM YYYY, hh:mm A') }}</small>
                                        </div>
                                        <p class="mb-2">{{ admin_name($timelines->causer_id) }}
                                            {{ ucwords($timelines->description) }} {{ ucwords($timelines->log_name) }} </p>
                                    </div>
                                    @if (ucwords($timelines->description) == 'Updated')
                                        <div>
                                            <button type="button" class="btn btn-label-primary getDetaislData"
                                                    data-type="updated" data-id="{{ $timelines->id }}"
                                                    data-token="{{ csrf_token() }}" data-bs-toggle="modal"
                                                    data-bs-target="#logdetailsModal">
                                                Show details
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                {{-- if has file like invoice --}}
                                {{--
                            <div class="d-flex">
                                <a href="javascript:void(0)" class="me-3">
                                    <img src="{{asset('storage/assets/img/icons/misc/pdf.png')}}" alt="PDF image" width="15" class="me-2">
                                    <span class="fw-medium text-body">invoices.pdf</span>
                                </a>
                            </div>
                            --}}
                                {{-- if has file like invoice --}}
                            </div>
                        </li>
                    @endforeach

                    <li class="timeline-end-indicator">
                        <i class="bx bx-check-circle"></i>
                    </li>
                </ul>
                <div class="text-end">
                    {{ $timeline->links() }}
                </div>
            </div>
        </div>
    </div>
    <!--/ Hoverable Table rows -->

    <div class="modal" id="modalTop" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id=""><span class="badge bg-label-primary">Student Timetable</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>

        </div>

    </div>
    <div class="modal fade" id="logdetailsModal" tabindex="-1" aria-labelledby="logdetailsModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="logdetailsModalLabel">Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="backData">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script>
        $('.course_details').on('click', function (e) {
            e.preventDefault();
            var num = $(this).data('id');
            var getCoursesUrl = ("{{ url('/management/get-course-schedules/') }}") + '/' + num;
            $.ajax({
                url: getCoursesUrl,
                type: 'get',
                success: function (data) {
                    $("#schedule-body").html('');
                    allCourseSchedule = data;
                    if (allCourseSchedule.length) {
                        allCourseSchedule.forEach((schedule) => {
                            let element = `<tr>

                            <td> ${schedule.value}</td>
                            <td> ${schedule.time}</td>
                            <td> <span class='badge bg-label-primary'>${schedule.duration} mins</span> </td>
                            </tr>`

                            $("#schedule-body").append(element);
                        });
                    } else {
                        $("#schedule-body").append(
                            '<tr> <td colspan="10" class="text-center" style="font-weight: bold;font-size: x-large;color: red;"> No Schedule Found </td>  </tr>'
                        );
                    }
                }
            });
        })
        $('.deleteStud').on('click', function (e) {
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
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
        $('.getDetaislData').on('click', function (e) {
            var token = $(this).data('token');
            var id = $(this).data('id');
            $.ajax({
                url: "{{ route('management.member_course.history.getdetails') }}",
                method: 'post',
                data: {
                    "_token": token,
                    "id": id,
                },

                beforeSend: function () {
                    $('#backData').html('<div class="loader"></div>');
                },
                success: function (data) {
                    if (data.status == '1') {
                        console.log(data.msg);
                        $('#backData').html(data.msg);
                    }
                },

            })
        });
    </script>
@endsection
