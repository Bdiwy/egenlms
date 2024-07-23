@php
    use Carbon\Carbon;
    use \App\Models\MemberCourseDetails;

    $haspermissionClassAction = false;
@endphp

@permission('class-action')
    @php $haspermissionClassAction = true; @endphp
@endpermission

@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('content')
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0 ">Class History</h5>
                <div class="dropdown">
                    <button type="button" class="btn btn-label-primary rounded-pill dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Actions
                    </button>
                    <div class="dropdown-menu">
                        @if ($haspermissionClassAction)
                            <a class="dropdown-item reverseClass" data-csrf_token="{{ csrf_token() }}"
                                data-session_id="{{ $data->id }}" href="#">
                                <i class='bx bx-revision'></i>
                                Reverse Action
                            </a>

                            <a class="dropdown-item add-queue" data-bs-toggle="modal" data-bs-target="#addQueueAction"
                                data-session_id="{{ $data->id }}" href="javascript:void(0);">
                                <i class='bx bx-plus'></i>
                                Add Queue
                            </a>
                            @if (in_array($data->status, [1, 2, 10]))
                                <a class="dropdown-item markAsAttended" data-bs-toggle="modal"
                                    data-bs-target="#markAsAttended" data-session_id="{{ $data->id }}"
                                    href="javascript:void(0);"><i class='bx bx-check'></i>
                                    Attend Class</a>
                            @endif
                            @if (in_array($data->status, [1, 2]))

                                @php
                                    if (is_null($data->group_id)) {
                                        if ($data->parent->course_type == 0) {
                                            $last_session = MemberCourseDetails::where(
                                                'member_course_id',
                                                $data->member_course_id,
                                            )
                                                ->orderBy('student_date', 'DESC')
                                                ->first();

                                            $student_date = Carbon::parse(
                                                $last_session->student_date,
                                            );

                                            $invoice_day = $student_date
                                                ->copy()
                                                ->setDay($data->parent->invoice_day);

                                            if ($invoice_day->lessThan($student_date)) {
                                                $invoice_day->addMonth();
                                            }
                                        }
                                    }
                                @endphp
                                <a class="dropdown-item cancelMarkClass" data-class_date="{{ $data->student_date }}"
                                    data-class_time="{{ $data->student_time }}" data-teacher_id="{{ $data->teacher_id }}"
                                    data-duration="{{ $data->duration }}"
                                    @if (is_null($data->group_id)) data-course_type="{{ $data->parent->course_type }}"
                                   @if ($data->parent->course_type == 0)
                                       data-invoice_date="{{ $invoice_day->lessThan(Carbon::now()) ? $invoice_day->addMonth()->subDay() : $invoice_day->subDay() }}" @endif
                                    @endif
                                    data-bs-toggle="modal" data-bs-target="#cancelClass"
                                    data-session_id="{{ $data->id }}"
                                    data-type="{{ $data->type }}"
                                    href="javascript:void(0);"><i class='bx bx-x'></i>
                                    Cancel Class</a>
                                @if ($data->type != 3)
                                    <a class="dropdown-item editClass" data-bs-toggle="modal" data-bs-target="#editClass"
                                        data-class_date="{{ $data->teacher_date }}"
                                        data-class_time="{{ $data->teacher_time }}"
                                        data-parent_id="{{ $data->parent_id }}" data-teacher_id="{{ $data->teacher_id }}"
                                        data-duration="{{ $data->duration }}" data-session_id="{{ $data->id }}"
                                        data-type="{{ $data->type }}" href="javascript:void(0);"><i
                                            class='bx bx-edit-alt'></i>
                                        Edit Class</a>
                                @endif
                                <a class="dropdown-item markAsAbsent" data-bs-toggle="modal" data-bs-target="#markAsabsent"
                                    data-session_id="{{ $data->id }}" data-session_type="{{ $data->type }}"
                                   @if (is_null($data->group_id)) data-course_type="{{ $data->parent->course_type }}"
                                   @if ($data->parent->course_type == 0)
                                       data-invoice_date="{{ $invoice_day->lessThan(Carbon::now()) ? $invoice_day->addMonth()->subDay() : $invoice_day->subDay() }}" @endif
                                   @endif
                                    href="javascript:void(0);"><i class='bx bxs-user-x'></i>
                                    Absent Class</a>
                            @endif
                        @endif
                        @if (in_array($data->status, [1, 2]))

                            <a class="dropdown-item sendTeacherLogin"
                               data-csrf_token="{{ csrf_token() }}"
                               data-user_id="{{ $data->teacher_id }}"
                               data-session_id="{{ $data->id }}"
                               href="javascript:void(0);"><i class='bx bxs-send'></i>
                                Send Teacher Login</a>
                            @if ($data->type == '3')
                                @php
                                    $isGroup = true;
                                @endphp
                            @else
                                @php
                                    $isGroup = false;
                                @endphp
                            @endif
                            @if ($isGroup === false)
                                <a class="dropdown-item sendParentLogin" data-csrf_token="{{ csrf_token() }}"
                                    data-user_id="{{ $data->parent_id }}" data-session_id="{{ $data->id }}"
                                    href="javascript:void(0);"><i class='bx bxs-send'></i>
                                    Send Student Login</a>
                            @endif
                            @if (!in_array($data->status, ['4', '8']))
                                <li>
                                    <form
                                        action="{{ route('management.members.member_course_details.delete_session', $data->id) }}"
                                        style="display: block" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input name="member_course_id" type="hidden"
                                            value="{{ $data->member_course_id }}" />
                                        <input name="session_id" type="hidden" value="{{ $data->id }}" />
                                        <a href="#" class="deleteStud dropdown-item">
                                            <i class="me-2 fa-regular fa-trash-can"></i>
                                            Delete
                                        </a>
                                    </form>
                                </li>
                            @endif
                        @endif
                    </div>
                </div>

            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <tbody class="table-border-bottom-0">
                            <tr>
                                <th>Session Date</th>
                                <td>{{ $data->admin_date }}</td>
                                <th>Session Time</th>
                                <td>{{ date('h:i A', strtotime($data->admin_time)) }}</td>
                            </tr>
                            <tr>
                                <th>Student Name:</th>
                                <td>
                                    @if ($data->type == '3')
                                        <span class="badge bg-label-warning">Group</span>
                                    @else
                                        <a
                                            href="{{ route('management.members.show', $data->student_id) }}">{{ student_name($data->student_id) }}</a>
                                    @endif
                                </td>

                                <th>Class Duration: </th>
                                <td><span class="badge bg-primary">{{ $data->duration }} m</span></td>
                            </tr>
                            <tr>
                                <th>Teacher Name:</th>
                                <td> <a
                                        href="{{ route('management.teachers.showy', $data->teacher_id) }}">{{ teacher_name($data->teacher_id) }}</a>
                                </td>

                                <th>Class Sumary: </th>
                                <td>{{ $data->summary ?? '--' }}</td>
                            </tr>
                            <tr>
                                <td>Course Name:</td>
                                <td>{{ course_name($data->active_course_id) }}</td>

                                <th>Homework: </th>
                                <td>{{ $data->homework ?? '--' }}</td>
                            </tr>
                            <tr>
                                <td>Status:</td>
                                <td><span data-status="{{ $data->id }}">
                                        {!! getStatusBadge($data->status) !!}

                                        @php
                                            $allowedValues = [5, 6, 7];
                                            $from_session = App\Models\MemberCourseDetails::select('id')
                                                ->where('reschedual_from', $data->id)
                                                ->first();
                                        @endphp
                                        @if (in_array($data->status, $allowedValues))
                                            @if (!is_null($from_session))
                                                <a
                                                    href="{{ route('management.ClassHistory', $from_session->id) }}">(to)</a>
                                            @else
                                                <span class="bg bg-label-warning">No Make-up</span>
                                            @endif
                                        @endif

                                        {!! !is_null($data->re_status)
                                            ? getStatusBadge($data->re_status) .
                                                '<a href="' .
                                                route('management.ClassHistory', $data->reschedual_from) .
                                                '">(from)</a>'
                                            : '' !!}
                                    </span></td>

                                <th>Note: </th>
                                <td>{{ $data->note ?? '--' }}</td>
                            </tr>
                            <tr>
                                <td>Files</td>
                                <td colspan="3">
                                    @if (!is_null($data->files))
                                        @if ($newfiles = explode(',', $data->files))
                                            @php $lastitem = end($newfiles); @endphp
                                            @foreach ($newfiles as $key => $file)
                                                <a class="badge mb-1 bg-primary text-white"
                                                    href="{{ asset('storage/' . $file) }}">File
                                                    ({{ ++$key }})
                                                </a>
                                                @if ($lastitem != $file)
                                                    <span class="">,</span>
                                                @endif
                                            @endforeach
                                        @else
                                            <a class="" href="{{ asset('storage/' . $file) }}">File
                                                (1)</a>
                                        @endif
                                    @else
                                        --
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex ">
                <button class="btn btn-label-primary mt-3" type="button" data-bs-toggle="modal"
                    data-bs-target="#showQueuesModal">
                    Show Queues ({{ Count($queues) }})
                </button>

                <button class="btn btn-label-warning mt-3 ms-2 me-2" type="button" data-bs-toggle="modal"
                    data-bs-target="#showLinksModal">
                    Direct  Links
                </button>

                    <form action="{{ route('management.send_report_again',$data->id) }}" method="post">
                        @csrf
                        @if($data->status == '8' && !is_null($data->summary) )
                            <button class="btn btn-label-primary mt-3 sendreport" type="button">
                                Send Report Again
                            </button>
                        @endif
                    </form>
                </div>


                <div class="modal fade" id="showLinksModal" tabindex="-1" aria-labelledby="showLinksModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="showLinksModalLabel">Direct links for sessions</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Account</th>
                                            <th>Link</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Student</td>
                                            <td>{{ route('student.session.classRoom', [base64_encode($data->id), '1']) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Teacher</td>
                                            <td>{{ route('teacher.session.classRoom', [base64_encode($data->id), '2']) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Admin</td>
                                            <td>{{ route('management.session.classRoom', [base64_encode($data->id), '3']) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="showQueuesModal" tabindex="-1" aria-labelledby="showQueuesModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="showQueuesModalLabel">Total Queues</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Added by</th>
                                            <th>Level</th>
                                            <th>Text</th>
                                            <th>Status</th>
                                            <th>Created at</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($queues as $queue)
                                            <tr>
                                                <td>{{ $counter++ }}</td>
                                                <td>{{ admin_name($queue->user_id) }}</td>
                                                <td>
                                                    @if ($queue->level == '1')
                                                        <span class="badge bg-label-danger">Urgent</span>
                                                    @elseif ($queue->level == '2')
                                                        <span class="badge bg-label-warning">Medium</span>
                                                    @else
                                                        <span class="badge bg-label-primary">Normal</span>
                                                    @endif
                                                </td>
                                                <td>{{ $queue->text }}</td>
                                                <td>{!! $queue->status
                                                    ? admin_name($queue->status) . ' Close it'
                                                    : '<span class="badge bg-label-danger">Still open</span>' !!}</td>
                                                <td>{{ date('Y-m-d h:i A', strtotime($queue->created_at)) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        @if (!is_null($data->group_id))

            <div class="card mt-4">
                <h5 class="card-header">Group Attendace</h5>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Student Name</th>
                                    <th>Attend</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @foreach ($data->groupSessions as $key => $item)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $item->student_date }}</td>
                                        <td>{{ $item->student_time }}</td>
                                        <td>{{ student_name($item->student_id) }}</td>
                                        <td>
                                            @if ($item->attend == null)
                                                <span class="badge bg-label-primary">--</span>
                                            @elseif($item->attend == 0)
                                                <span class="badge bg-label-danger">Absent</span>
                                            @else
                                                <span class="badge bg-label-success">Attend</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
            <br>
        @endif






        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title m-0">Class Activity</h5>
            </div>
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
                                                class="text-muted">{{ Carbon::parse($timelines->created_at)->isoFormat('Do MMMM YYYY, hh:mm A') }}</small>
                                        </div>
                                        <p class="mb-2">
                                            @if ($timelines->causer_type == 'App\Models\Teacher')
                                                <a
                                                    href="{{ route('management.teachers.showy', $data->teacher_id) }}">{{ teacher_name($timelines->causer_id) }}</a>
                                            @elseif ($timelines->causer_type == 'users')
                                                {{ admin_name($timelines->causer_id) }}
                                            @endif
                                            {{ ucwords($timelines->description) }} {{ ucwords($timelines->log_name) }}
                                        </p>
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
            </div>
        </div>

        @include('management.components.model_homepage__btn_Actions')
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
    </div>
@endsection


@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ asset('assets/js/homepage.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        $(function() {
            $('.select2').select2({
                dropdownParent: $('#editClass')
            });

            $('.basicFlatpickr').flatpickr({
                mode: 'range',
            })
            $('.time-picker').flatpickr({
                enableTime: true,
                noCalendar: true,
            })

            $('.deleteStud').on('click', function(e) {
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
            $('.sendreport').on('click', function (e) {
                e.preventDefault();
                var form = $(this).parents('form');
                Swal.fire({
                    html: `Are you sure you want to send <strong>Report</strong> again?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes, Send!",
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

        })
    </script>

    <script>
        $('.changeStauts').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Change Stauts</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Change Status!",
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
                url: "{{ route('management.classdetails.history.getdetails') }}",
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
