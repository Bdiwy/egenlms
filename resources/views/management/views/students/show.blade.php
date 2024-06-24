@extends('management.views.students.showtemplate')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection
@permission('show-families-details')
    @section('show_parent_content')
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h5 class="mb-0">Family Members</h5>
                    @permission('add-child')
                        <a href="{{ route('management.members.create', $data->id) }}" class="btn btn-primary me-3">
                            <i class="fa-solid fa-plus"></i> Add new child
                        </a>
                    @endpermission
                </div>
                <div class="mb-3">
                    <div class="table-responsive">
                        <table class="table border-top">
                            <thead>
                                <tr>
                                    <th rowspan="1" colspan="1">Student</th>
                                    <th rowspan="1" colspan="1">Status</th>
                                    <th class="text-nowrap" rowspan="1" colspan="1">Teacher Name</th>
                                    <th class="text-nowrap" rowspan="1" colspan="1">Course Detials</th>
                                    <th rowspan="1" colspan="1">Subscription</th>
                                    <th rowspan="1" colspan="1">Options</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data->familyMembers as $student)
                                    <tr>
                                        <td>
                                            <a href="{{ route('management.members.show', $student->id) }}"
                                                title="View Child Profile">
                                                {{ $student->name }}
                                            </a>
                                        </td>

                                        <td>

                                            @if ($student->status == 'Active')
                                                <span class="badge bg-label-success">{{ $student->status }}</span>
                                            @elseif($student->status == 'Suspended')
                                                <span class="badge bg-label-dark">{{ $student->status }}</span>
                                            @elseif($student->status != null)
                                                <span class="badge bg-label-dark">{{ $student->status }}</span>
                                            @else
                                                <span class="badge bg-label-warning">Not Defined</span>
                                            @endif

                                        </td>
                                        @php
                                            $courses = getCourseDefailsOfStudent($student->id);
                                            $lastcourse = end($courses);
                                        @endphp
                                        <td>
                                            @forelse ($courses as $student_course)
                                                <a href="{{ route('management.teachers.showy', $student_course->teacher_id) }}"
                                                    class="badge bg-label-primary d-block mb-1" title="View Teacher Profile">
                                                    {{ teacher_name($student_course->teacher_id) }}
                                                </a>
                                            @empty
                                                <span class="badge bg-label-danger">Not Added</span>
                                            @endforelse

                                        </td>
                                        <td>
                                            @forelse ($courses as $student_course)
                                                <a href="{{ route('management.CourseHistory', $student_course->id) }}"
                                                    type="button"
                                                    class="badge bg-label-primary d-block mb-1">{{ $student_course->course->name }}</a>
                                            @empty
                                                <span class="badge bg-label-danger">Not Added</span>
                                            @endforelse
                                        </td>

                                        <td>
                                            @forelse ($courses as $student_course)
                                                <div class="col-6">
                                                    <span
                                                        class="badge bg-label-primary d-block mb-1">{{ $student_course->total_hours }}
                                                        H</span>
                                                </div>
                                            @empty
                                                <span class="badge bg-label-danger">Not Added</span>
                                            @endforelse
                                        </td>

                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button"
                                                    class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end" style="">
                                                    <li>
                                                        <a href="{{ route('management.members.show', $student->id) }}"
                                                            class="dropdown-item">
                                                            <i class="fa-regular fa-eye"></i> Show Details
                                                        </a>
                                                    </li>
                                                    <li>
                                                        @if ($data->status == 'Active' && $student->status == 'Active')
                                                            <a href="{{ route('management.members.member_courses.create', [$data->id, $student->id]) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-solid fa-plus"></i> Add Courses
                                                            </a>
                                                    </li>
                                @endif
                                @if (($data->status == 'Active' && $student->status == 'Active') || $student->status == 'Trail')
                                    <li>
                                        <a href="{{ route('management.trials.create', $student->id) }}" class="dropdown-item">
                                            <i class="fa-solid fa-plus"></i> Add new
                                            trial</a>
                                    </li>
                                @endif
                                @permission('request-schedule')
                                    <li>
                                        <a href="{{ route('management.request-schedule', [$data->id, $student->id]) }}"
                                            class="dropdown-item">
                                            <i class="fa-solid fa-magnifying-glass"></i> Search Teacher
                                        </a>
                                    </li>
                                @endpermission
                                <li>
                                    <a href="{{ route('management.members.edity', [$data->id, $student->id]) }}"
                                        class="dropdown-item">
                                        <i class="fa-regular fa-pen-to-square"></i> Edit
                                        {{ $student->name }}
                                    </a>
                                </li>
                                {{-- @permission('delete-course') --}}
                                {{-- <li>

                                            <form action="{{ route('management.members.member_courses.destroy', [$data->id,$student->id,$course->id]) }}"
                                                style="" class="" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <a href="javascript:;" class="dropdown-item deleteStud">
                                                   <i class="fa-regular fa-trash-can"></i> Delete Course
                                                </a>
                                            </form>
                                        </li> --}}
                                {{-- @endpermission --}}
                                @permission('delete-students')
                                    <li>
                                        <form action="{{ route('management.members.destroy', $student->id) }}" style=""
                                            class="" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <a href="javascript:" class="dropdown-item deleteStud">
                                                <i class="fa-regular fa-trash-can"></i> Delete
                                                {{ $student->name }}
                                            </a>
                                        </form>
                                    </li>
                                @endpermission
                    </div>
                </div>
                </td>
                </tr>
                @endforeach


                </tbody>
                </table>
            </div>
            {{-- </div> --}}
        </div>
        </div>
        </div>
        <!-- /Project table -->

        <!-- Activity Timeline -->
        <div class="card mb-4">
            <h5 class="card-header">Profile Activity</h5>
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
                                            <img src="{{ asset('storage/assets/img/icons/misc/pdf.png') }}" alt="PDF image"
                                                width="15" class="me-2">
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

        <div class="modal fade" id="logdetailsModal" tabindex="-1" aria-labelledby="logdetailsModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="logdetailsModalLabel">Details</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="backData">

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        {{-- <button type="submit" class="btn btn-primary">Save changes</button> --}}
                    </div>
                </div>
            </div>
        </div>
    @endsection
@endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script>
        $('.basicFlatpickr').flatpickr({
            minDate: 'today',
        });
        var check = true;
        $('.showPassword').on('click', function(e) {
            e.preventDefault();
            var password = $('.textOfPassword').data('password');
            var stars = '***********';

            if (check) {
                $('.textOfPassword').html(password);
                check = false;
            } else {
                $('.textOfPassword').html(stars);
                check = true;
            }
        });

        $('#login_as').on('click', function(e) {
            $.ajax({
                url: "{{ route('management.student.login_as') }}",
                method: 'post',
                data: {
                    "_token": "{{csrf_token()}}",
                    "id": "{{$data->id}}",
                },

                beforeSend: function() {
                    $('#backData').html('<div class="loader"></div>');
                },
                success: function(data) {
                    if (data.status == '1') {
                        window.open(data.redirect_url, '_blank', 'width=800,height=600');
                    }
                },

            })
        });

        $('.deleteStud,.deletForm').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            console.log('llllo');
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


        $('.deactivateStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Deactivate</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Deactivate!",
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
                    confirmButton: "btn btn-primary mr-2",
                    cancelButton: "btn btn-danger ml-3"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });

        $('.getDetaislData').on('click', function(e) {
            var token = $(this).data('token');
            var id = $(this).data('id');
            $.ajax({
                url: "{{ route('management.family.history.getdetails') }}",
                method: 'post',
                data: {
                    "_token": token,
                    "id": id,
                },

                beforeSend: function() {
                    $('#backData').html('<div class="loader"></div>');
                },
                success: function(data) {
                    if (data.status == '1') {
                        console.log(data.msg);
                        $('#backData').html(data.msg);
                    }
                },

            })
        });
    </script>
@endsection
