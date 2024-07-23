@php
    use Carbon\Carbon;
    use \App\Models\MemberCourseDetails;
    $headers = [
        $resource['header'] => '#',
    ];
    $counter = 1;
    $haspermissionClassAction = false;
    $isGroup = false;
@endphp
@permission('class-action')
    @php $haspermissionClassAction = true; @endphp
@endpermission
@extends('management.layouts.app')
@permission('dashboard')
    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/card-analytics.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />

        <style>
            .report-list-item span {
                font-size: 14px
            }

            .report-list-item h5 {
                font-size: 14px;
                font-weight: bold;
            }

            .click-to-go {
                color: var(--bs-card-color);
            }
        </style>

    @endsection
    @section('title', 'Dashboard')

@section('content')
    <div class="col-12">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header collapsed " data-card-id="regularClasses">
                        <a href="javascript:void(0);" class="d-flex justify-content-between card-collapsible">
                            <div>
                                <h5 class="card-title mb-0">Regular Classes Report</h5>
                            </div>

                            <i class="tf-icons bx bx-chevron-down"></i>
                        </a>
                    </div>

                    @include('management.components.regularClasses')
                </div>
            </div>
            <div class="col-md-4 my-2 my-md-0">
                <div class="card">
                    <div class="card-header collapsed " data-card-id="trialClasses">
                        <a href="javascript:void(0);" class="d-flex justify-content-between card-collapsible">
                            <div>
                                <h5 class="card-title mb-0">Trial Classes Report</h5>
                            </div>

                            <i class="tf-icons bx bx-chevron-down"></i>
                        </a>
                    </div>

                    @include('management.components.trialClasses')
                </div>
            </div>

            <div class="col-md-2">
                <div class="card">
                    <div class="card-header collapsed " data-card-id="helpers">
                        <a href="javascript:void(0);" class="d-flex justify-content-between card-collapsible">
                            <div>
                                <h5 class="card-title mb-0">Helpers</h5>
                            </div>

                            <i class="tf-icons bx bx-chevron-down"></i>
                        </a>
                    </div>

                    @include('management.components.helpers')
                </div>
            </div>


            <!-- Tools -->
            <div class="mt-4 col-12">
                <div class="card">
                    <div class="card-header collapsed ">
                        <a href="javascript:void(0);" class="d-flex justify-content-between card-collapsible">
                            <div>
                                <h5 class="card-title mb-0">Filter classes</h5>
                            </div>

                            <i class="tf-icons bx bx-chevron-down"></i>
                        </a>
                    </div>


                    <div class="card-body collapse">
                        <form action="{{ route('management.home') }}">
                            <input name="{{ $type }}" value="{{ $parameter }}" hidden>
                            <div class="row">


                                <div class="col-md-3 mt-2 mt-md-0">

                                    <div class="dateRangePicker">
                                        <div class="input-group input-daterange" id="bs-datepicker-daterange">
                                            <span class="input-group-text">Range</span>
                                            <input type="date" name="date_range" value="{{ date('Y-m-d', time()) }}"
                                                placeholder="MM/DD/YYYY" class="basicFlatpickr form-control">
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-3 d-flex mt-2 mt-md-0">
                                    <div class="input-group">
                                        <input type="time" name="from_time" value="{{ request()->from_time }}"
                                            class="form-control time-picker" placeholder="HH:MM">
                                        <input type="time" name="to_time" value="{{ request()->to_time }}"
                                            class="form-control time-picker" placeholder="HH:MM">
                                    </div>
                                </div>


                                <div class="group col-md-3 mt-2 mt-md-0">

                                    <select class="form-select select2 col-3  " name="teacher_id"
                                        aria-label="Default select example">
                                        <option value="">Select Teacher</option>

                                        @foreach ($teachers as $teacher)
                                            <option @if (request()->has('teacher_id') && request()->teacher_id == $teacher->id) selected @endif
                                                value="{{ $teacher->id }}">
                                                {{ $teacher->first_name . ' ' . $teacher->last_name }}</option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="group col-md-3 mt-2 mt-md-0">
                                    <select class="form-select select2 col-3" name="student_id"
                                        aria-label="Default select example">
                                        <option value="">Select Family</option>

                                        @foreach ($families as $family)
                                            <option @if (request()->has('student_id') && request()->student_id == $family->id) selected @endif
                                                value="{{ $family->id }}">
                                                {{ $family->first_name . ' ' . $family->last_name }}</option>
                                        @endforeach
                                    </select>


                                </div>
                                <div class="group d-flex justify-content-end" style="margin-top: 10px">
                                    <button type="submit" class="ms-2 btn btn-primary">Search</button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
            <!-- /Tools -->

            <div class="col-12 mt-4">
                <!-- Hoverable Table rows -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            Classes Of
                            <span class="badge bg-label-primary">{{ $dateViews }}</span>
                        </h5>
                        <form action="{{ route('management.home-details') }}" method="GET" class="mb-0">
                            <input type="hidden" name="data" value="{{ json_encode($data) }}">
                            <button type="submit" class="btn btn-primary">Download Excel</button>
                        </form>
                    </div>


                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Class Time</th>
                                    <th>Student/Group Name</th>
                                    <th>Teacher Name</th>
                                    <th>Course Details</th>
                                    <th>Left hours</th>
                                    <th>Class Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @forelse ($data as $item)
                                    <tr class="">
                                        <td>{{ $counter++ }}</td>
                                        <td>
                                            <div>
                                                @if ($isfilter)
                                                    {{ date('Y-m-d', strtotime($item->admin_date)) }}
                                                @endif
                                            </div>
                                            <div>{{ date('h:i a', strtotime($item->admin_time)) }}</div>
                                        </td>
                                        <td>
                                            @if ($item->type == '3')
                                                {{-- it is group --}}
                                                @php
                                                    $isGroup = true;
                                                @endphp
                                                <span class="badge bg-label-warning">{{ $item->group->name }}</span>
                                            @else
                                                @php
                                                    $isGroup = false;
                                                @endphp
                                                <a
                                                    href="{{ route('management.members.show', $item->student->id) }}">{{ $item->student->name }}</a>
                                                <div class="small">
                                                    @if ($isfilter)
                                                        {{ date('Y-m-d', strtotime($item->student_date)) }}
                                                    @endif
                                                </div>
                                                <small>{{ date('h:i a', strtotime($item->student_time)) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if (!is_null($item->teacher))
                                                <a
                                                    href="{{ route('management.teachers.showy', $item->teacher->id) }}">{{ $item->teacher->first_name . ' ' . $item->teacher->last_name }}</a>
                                                <div class="small">
                                                    @if ($isfilter)
                                                        {{ date('Y-m-d', strtotime($item->teacher_date)) }}
                                                    @endif
                                                </div>
                                                <small>{{ date('h:i a', strtotime($item->teacher_time)) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $item->course_material->name }}
                                            <p><small>({{ $item->duration }} mins)</small></p>
                                        </td>
                                        <td>
                                            {!! hours_left($item->member_course_id, $item->type) !!}
                                        </td>
                                        <td>

                                            <a href="{{ route('management.ClassHistory', $item->id) }}"
                                                data-status="{{ $item->id }}">
                                                {!! getStatusBadge($item->status) !!}<br>
                                                {!! !is_null($item->re_status)
                                                    ? getStatusBadge($item->re_status) .
                                                        '<a href="' .
                                                        route('management.ClassHistory', $item->reschedual_from) .
                                                        '">(from)</a>'
                                                    : '' !!}
                                                <p><small> Show Details </small></p>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if (!is_null($item->teacher) and in_array($item->status, [1, 2, 10]))
                                                    <a target="_blank" class="btn btn-label-success me-2"
                                                        data-session_id="{{ $item->id }}"
                                                        href="{{ route('management.session.classRoom', [base64_encode($item->id), '3']) }}"><i
                                                            class='bx bx-door-open'></i>
                                                    </a>
                                                @endif
                                                <div class="dropdown">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bx bx-dots-vertical-rounded"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        @if ($haspermissionClassAction)
                                                            @php
                                                                if (is_null($item->group_id)) {
                                                                    if ($item->parent->course_type == 0) {
                                                                        $invoice_day = Carbon::now()->setDay(
                                                                            $item->parent->invoice_day,
                                                                        );
                                                                    }
                                                                }
                                                            @endphp
                                                            @if (!($item->status == 1))
                                                                <a class="dropdown-item reverseClass"
                                                                    data-csrf_token="{{ csrf_token() }}"
                                                                    data-session_id="{{ $item->id }}" href="#">
                                                                    <i class='bx bx-revision'></i>
                                                                    Reverse Action
                                                                </a>
                                                            @endif
                                                            <a class="dropdown-item add-queue" data-bs-toggle="modal"
                                                                data-bs-target="#addQueueAction"
                                                                data-session_id="{{ $item->id }}"
                                                                href="javascript:void(0);">
                                                                <i class='bx bx-plus'></i>
                                                                Add Queue
                                                            </a>
                                                            @if (in_array($item->status, [1, 2, 10]))

                                                                <a class="dropdown-item markAsAttended"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#markAsAttended"
                                                                    data-session_id="{{ $item->id }}"
                                                                    href="javascript:void(0);"><i class='bx bx-check'></i>
                                                                    Attend Class</a>
                                                            @endif
                                                            @if (in_array($item->status, [1, 2]))
                                                                @php
                                                                    if (is_null($item->group_id)) {
                                                                        if ($item->parent->course_type == 0) {
                                                                            $last_session = MemberCourseDetails::where(
                                                                                'member_course_id',
                                                                                $item->member_course_id,
                                                                            )
                                                                                ->orderBy('student_date', 'DESC')
                                                                                ->first();

                                                                            $student_date = Carbon::parse(
                                                                                $last_session->student_date,
                                                                            );

                                                                            $invoice_day = $student_date
                                                                                ->copy()
                                                                                ->setDay($item->parent->invoice_day);

                                                                            if ($invoice_day->lessThan($student_date)) {
                                                                                $invoice_day->addMonth();
                                                                            }
                                                                        }
                                                                    }
                                                                @endphp

                                                                @if (is_null($item->group_id))
                                                                    <a class="dropdown-item cancelMarkClass"
                                                                        data-class_date="{{ $item->student_date }}"
                                                                        data-class_time="{{ $item->student_time }}"
                                                                        data-teacher_id="{{ $item->teacher_id }}"
                                                                        data-duration="{{ $item->duration }}"
                                                                        data-course_type="{{ $item->parent->course_type }}"
                                                                        @if ($item->type == 1) data-count="{{ $item->member_course->count }}"
                                                                   data-cancel_count="{{ $item->member_course->count_cancel }}"
                                                                   @if ($item->parent->course_type == 0)
                                                                       data-invoice_date="{{ $invoice_day->lessThan(Carbon::now()) ? $invoice_day->addMonth()->subDay() : $invoice_day->subDay() }}" @endif
                                                                        @endif
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#cancelClass"
                                                                        data-session_id="{{ $item->id }}"
                                                                        data-type="{{ $item->type }}"
                                                                        href="javascript:void(0);"><i class='bx bx-x'></i>
                                                                        Cancel Class</a>
                                                                @endif
                                                                <a class="dropdown-item markAsAbsent"
                                                                    data-bs-toggle="modal" data-bs-target="#markAsabsent"
                                                                    data-session_id="{{ $item->id }}"
                                                                    data-session_type="{{ $item->type }}"
                                                                    href="javascript:void(0);"><i
                                                                        class='bx bxs-user-x'></i>
                                                                    Absent Class</a>
                                                                <a class="dropdown-item editClass" data-bs-toggle="modal"
                                                                    data-bs-target="#editClass"
                                                                    data-class_date="{{ $item->admin_date }}"
                                                                    data-class_time="{{ $item->admin_time }}"
                                                                    data-parent_id="{{ $item->parent_id }}"
                                                                    data-teacher_id="{{ $item->teacher_id }}"
                                                                    data-duration="{{ $item->duration }}"
                                                                    data-session_id="{{ $item->id }}"
                                                                    data-type="{{ $item->type }}"
                                                                    href="javascript:void(0);"><i
                                                                        class='bx bx-edit-alt'></i>
                                                                    Edit Class</a>
                                                                <a class="dropdown-item sendWhatsappMessage"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#sendWhatsappMessage"
                                                                    data-teacher_id="{{ $item->teacher_id }}"
                                                                    data-parent_id="{{ $item->parent_id }}"
                                                                    data-session_id="{{ $item->id }}"
                                                                    data-session-type="{{ $item->type }}"
                                                                    href="javascript:void(0);"><i class='bx bxs-send'></i>
                                                                    Send WA Message</a>
                                                            @endif

                                                        @endif
                                                        @if (in_array($item->status, [1, 2]))
                                                            <a class="dropdown-item sendTeacherLogin"
                                                                data-csrf_token="{{ csrf_token() }}"
                                                                data-user_id="{{ $item->teacher_id }}"
                                                                data-session_id="{{ $item->id }}"
                                                                href="javascript:void(0);"><i class='bx bxs-send'></i>
                                                                Send Teacher Login</a>
                                                            @if ($isGroup === false)

                                                                <a class="dropdown-item sendParentLogin"
                                                                    data-csrf_token="{{ csrf_token() }}"
                                                                    data-user_id="{{ $item->parent_id }}"
                                                                    data-session_id="{{ $item->id }}"
                                                                    href="javascript:void(0);"><i class='bx bxs-send'></i>
                                                                    Send Student Login</a>
                                                            @endif
                                                        @endif
                                                        @if ($item->status == 2)
                                                            <a class="dropdown-item sendReminder"
                                                                data-csrf_token="{{ csrf_token() }}"
                                                                data-session_id="{{ $item->id }}"
                                                                href="javascript:void(0);"><i class='bx bxs-send'></i>
                                                                Send Reminder</a>
                                                        @endif
                                                        <a class="dropdown-item"
                                                            href="{{ route('management.ClassHistory', $item->id) }}"><i
                                                                class='bx bxs-detail'></i>
                                                            More Actions</a>
                                                    </div>
                                                </div>
                                            </div>

                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8">
                                                <div class="alert alert-danger">No session today</div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!--/ Hoverable Table rows -->
                        @include('management.components.model_homepage__btn_Actions')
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
    <!-- Main JS -->
    <script src="{{ asset('storage/assets/js/main.js') }}"></script>
    <!-- Page JS -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const collapseElementList = [].slice.call(document.querySelectorAll('.card-collapsible'));

            // Function to get a cookie by name
            function getCookie(name) {
                let value = "; " + document.cookie;
                let parts = value.split("; " + name + "=");
                if (parts.length === 2) return parts.pop().split(";").shift();
            }

            // Function to set a cookie
            function setCookie(name, value, days) {
                let expires = "";
                if (days) {
                    let date = new Date();
                    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                    expires = "; expires=" + date.toUTCString();
                }
                document.cookie = name + "=" + (value || "") + expires + "; path=/";
            }

            // Initialize card states based on cookies
            let allCardsState = getCookie('allCardsState');
            if (allCardsState === 'open') {
                collapseElementList.forEach(function(collapseElement) {
                    let header = collapseElement.closest('.card-header');
                    header.classList.remove('collapsed');
                    header.nextElementSibling.classList.add('show');
                });
            } else {
                collapseElementList.forEach(function(collapseElement) {
                    let header = collapseElement.closest('.card-header');
                    header.classList.add('collapsed');
                    header.nextElementSibling.classList.remove('show');
                });
            }

            // Event listener for card header clicks
            if (collapseElementList) {
                collapseElementList.forEach(function(collapseElement) {
                    collapseElement.addEventListener('click', event => {
                        event.preventDefault();

                        const allCollapses = document.querySelectorAll('.card .collapse');
                        let shouldOpen = !collapseElement.closest('.card-header').classList
                            .contains('collapsed');

                        allCollapses.forEach(collapse => {
                            let cardHeader = collapse.previousElementSibling;
                            if (shouldOpen) {
                                collapse.classList.remove('show');
                                cardHeader.classList.add('collapsed');
                            } else {
                                collapse.classList.add('show');
                                cardHeader.classList.remove('collapsed');
                            }
                        });

                        // Toggle state of all collapse elements
                        if (shouldOpen) {
                            collapseElementList.forEach(function(el) {
                                el.closest('.card').querySelector('.collapse').classList
                                    .remove('show');
                                el.closest('.card-header').classList.add('collapsed');
                            });
                        } else {
                            collapseElementList.forEach(function(el) {
                                el.closest('.card').querySelector('.collapse').classList
                                    .add('show');
                                el.closest('.card-header').classList.remove('collapsed');
                            });
                        }

                        // Save the new state in the cookie
                        setCookie('allCardsState', shouldOpen ? 'closed' : 'open',
                            7); // Save state in cookie for 7 days
                    });
                });
            }
        });
    </script>

    <script>
        $(document).ready(function() {

            $('.basicFlatpickr').flatpickr({
                mode: 'range',
                defaultDate: {!! $flatpicker !!}
            })

            $('.basicFlatpickr_reschedual').flatpickr({})

            $('.time-picker').flatpickr({
                enableTime: true,
                noCalendar: true,
            })
            $('.select2').select2({});
            $('.select2_ed').select2({
                dropdownParent: $('#editClass')
            });

            $(".sendReminder").on('click', function name(e) {
                e.preventDefault();
                let csrf_token = $(this).data('csrf_token');
                let session_id = $(this).data('session_id');
                Swal.fire({
                    html: `Are you sure ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes!",
                    cancelButtonText: 'Cancel',
                    customClass: {
                        confirmButton: "btn btn-primary mr-2",
                        cancelButton: "btn btn-danger ml-3"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        var routey = "/management/send-session-reminder";

                        $.ajax({
                            url: link + routey,
                            type: 'post',
                            data: {
                                session_id: session_id,
                                _token: csrf_token,
                            },
                            success: function(data) {
                                if (data.status == 1) {
                                    Swal.fire(
                                        'Successfully',
                                        data.msg,
                                        'success'
                                    );
                                } else if (data.status == 2) {
                                    Swal.fire(
                                        'Warning',
                                        data.notes,
                                        'warning'
                                    )
                                } else {
                                    Swal.fire(
                                        'Error',
                                        data.msg,
                                        'error'
                                    )
                                }
                            },
                        });
                    }
                });
            });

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

            function getcurrentHoursSessions(type, element) {
                $.ajax({
                    url: "{{ route('management.getdata') }}",
                    method: 'GET',
                    data: {
                        type: type
                    },
                    beforeSend: function() {
                        $('#' + element).html(
                            '<span style="width: 10px;height:10px" class="spinner-border loader-sm"></span>'
                        );
                    },
                    success: function(response) {
                        // Update the table with new data
                        if (type == '4') {
                            $('#' + element).html(response.count);
                        } else {
                            $('#' + element).html(response.data);
                        }
                    },
                    error: function(error) {
                        console.error('Error fetching data:', error);
                        $('#' + element).html('0');

                    }
                });
            }

            getcurrentHoursSessions('1', "currentHoursSessions")

            $('.currentHoursSessions').on('click', function(e) {
                getcurrentHoursSessions('1', "currentHoursSessions")
            })
            $('.waitingClassesSessions').on('click', function(e) {
                getcurrentHoursSessions('2', "waitingClassesSessions")
            });
            $('.runningClassesSessions').on('click', function(e) {
                getcurrentHoursSessions('3', "runningClassesSessions")
            });


            var pendingClassess = 0;
            $('.pendingClassess').each(function() {
                if ($(this).html() == "1" || $(this).html() == "0") {
                    pendingClassess++
                }
            })

            $('#lastTodaySessions').html(pendingClassess)
            getcurrentHoursSessions('4', "returnedTodayClasses")

            function getHelpers(type, element) {
                $.ajax({
                    url: "{{ route('management.getHelperData') }}",
                    method: 'GET',
                    data: {
                        type: type,
                    },
                    beforeSend: function() {
                        $('#' + element).html(
                            '<span style="width: 10px;height:10px" class="spinner-border loader-sm"></span>'
                        );
                    },
                    success: function(response) {
                        // Update the table with new data
                        $('#' + element).html(response.count);
                    },
                    error: function(error) {
                        console.error('Error fetching data:', error);
                        $('#' + element).html('0');

                    }
                });
            }

            $('.lastTodaySessions').on('click', function(e) {
                getHelpers('1', "lastTodaySessions")
            });
            $('.currentHoursSessions').on('click', function(e) {
                getHelpers('2', "currentHoursSessions")
            });

            getHelpers(1, 'lastTodaySessions');
            getHelpers(2, 'currentHoursSessions');

            /*
            var currentPage = 1;
            var perPage = 10;

            function fetchData(page, perPage) {
                $.ajax({
                    url: "{{ route('management.getdata') }}",
                    method: 'GET',
                    data: {
                        page: page,
                        perPage: perPage
                    },
                    success: function(response) {
                        // Update the table with new data
                        updateTable(response.data);
                    },
                    error: function(error) {
                        console.error('Error fetching data:', error);
                    }
                });
            }

            function updateTable(data) {
                // Update your table with the fetched data
                var table = $('#data-table');

                // Append new rows to the table
                data.forEach(function(row) {
                    var newRow = '<tr><td>' + row.column1 + '</td><td>' + row.column2 + '</td></tr>';
                    table.append(newRow);
                });
            }

            function loadMore() {
                currentPage++;
                fetchData(currentPage, perPage);
            }

            // Infinite scrolling
            $(window).on('scroll', function() {
                if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
                    loadMore();
                }
            });

            // Load more button click
            $('#load-more').on('click', function() {
                loadMore();
            });

            // Initial data fetch
            $(document).ready(function() {
                fetchData(currentPage, perPage);
            });
            */
        })
    </script>

@endsection
@endpermission
