@extends('student.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/apex-charts/apex-charts.css') }}">

    <style>
        td {
            vertical-align: middle;
            /* You can change this value to 'top', 'bottom', 'middle', etc. */
        }
    </style>
@endsection


@section('content')
    <div class="col-12">

        <div class="card bg-transparent shadow-none border-0 my-4">
            <div class="card-body row p-0 pb-3">
                <div class="col-12 col-md-8 card-separator">
                    <div class="d-flex justify-content-between mb-2">
                        <h3>Welcome back, {{ Auth::guard('student')->user()->first_name }} 👋🏻</h3>
                        <a class="btn btn-warning d-grid w-30 ms-5" id="add-trial"
                            href="{{ route('student.trial') }}">Request Trial</a>
                    </div>
                    <div class="col-12 col-lg-7">
                        <p>Your progress this week is Awesome. let's keep it up !</p>
                    </div>
                    <div class="d-flex justify-content-between flex-wrap gap-3 me-5">
                        <div class="d-flex align-items-center gap-3 me-4 me-sm-0">
                            <span class="bg-label-primary p-2 rounded">
                                <i class="bx bx-laptop bx-sm"></i>
                            </span>
                            <div class="content-right">
                                <p class="mb-0">Total Hours</p>
                                <h4 class="text-primary mb-0">{{ $courses_data[0] }}</h4>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="bg-label-info p-2 rounded">
                                <i class="bx bx-bulb bx-sm"></i>
                            </span>
                            <div class="content-right">
                                <p class="mb-0">Remaining Hours</p>
                                <h4 class="text-info mb-0">{{ $courses_data[1] }}</h4>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="bg-label-warning p-2 rounded">
                                <i class="bx bx-check-circle bx-sm"></i>
                            </span>
                            <div class="content-right">
                                <p class="mb-0">Hours Taken</p>
                                <h4 class="text-warning mb-0">{{ $courses_data[2] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 ps-md-3 ps-lg-5 pt-3 pt-md-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div>
                                <h5 class="mb-2">Time Spendings</h5>
                                <p class="mb-4">Weekly report</p>
                            </div>
                            <div class="time-spending-chart">
                                <h3 class="mb-2">231<span class="text-muted">h</span> 14<span class="text-muted">m</span>
                                </h3>
                                <span class="badge bg-label-success">+18.4%</span>
                            </div>
                        </div>
                        <div id="leadsReportChart"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Hour chart End  -->
        <!-- Topic and Instructors -->
        <div class="row mb-4 g-4">
            <div class="col-12 col-xl-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="demo-inline-spacing">Today's Classes</h5>
                        <a href="{{ route('student.todaySessions') }}" class="btn btn-label-primary d-grid w-30 ms-5">Show
                            More</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive text-nowrap">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Class Time</th>
                                        <th>Student Name</th>
                                        <th>Teacher Name</th>
                                        <th>Class Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @forelse ($sname as $item)
                                        <tr>
                                            <td>{{ date('g:i A', strtotime($item->student_time)) }}</td>
                                            <td>{{ student_name($item->student_id) }}</td>
                                            <td>{{ teacher_name($item->teacher_id) }}</td>



                                            <td><span data-status="{{ $item->id }}">{!! getStatusBadge($item->status) !!}</span></td>

                                            <td class="actions{{ $item->id }}">
                                                @if ($today_search == $item->student_date)
                                                    @if ($item->status == '1')
                                                        <a type="button" class="btn btn-label-primary w-27 enter_class"
                                                            data-session_id="{{ $item->id }}"
                                                            href="{{ meating_link($item->teacher_id) }}">Enter</a>
                                                    @endif
                                                    @if ($item->status == '2' or $item->status == '10')
                                                        <a type="button" class="btn btn-label-primary enter_class"
                                                            data-session_id="{{ $item->id }}"
                                                            href="{{ meating_link($item->teacher_id) }}">Enter Again</a>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8">
                                                <div class="alert alert-danger">No sessions today</div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4 col-md-6">
                <div class="card h-100" style="max-width: 90%">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="card-title mb-0">
                            <h5 class="m-0 me-2">Your Teachers</h5>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-borderless border-top">
                            <tbody>
                                @forelse ($teachersAndStudents as $teacher_name => [$student_name, $image])
                                    <tr>
                                        <td>
                                            <div class="d-flex justify-content-start align-items-center mt-lg-4">
                                                <div class="avatar me-3">
                                                    <img src="{{ $image }}" alt="Avatar" class="rounded-circle" />
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <h6 class="mb-1 text-truncate">{{ $teacher_name }}</h6>
                                                    <small class="text-truncate text-muted">{{ $student_name }}'s
                                                        Teacher</small>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">
                                            <div class="alert alert-danger">No Teachers</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4 g-4">
            <div class="col-12 col-xl-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="demo-inline-spacing">Groups Classes</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive text-nowrap">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Class Time</th>
                                        <th>Student Name</th>
                                        <th>Teacher Name</th>
                                        <th>Class Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @forelse ($sname as $item)
                                        <tr>
                                            <td>{{ date('g:i A', strtotime($item->student_time)) }}</td>
                                            <td>{{ student_name($item->student_id) }}</td>
                                            <td>{{ teacher_name($item->teacher_id) }}</td>



                                            <td><span data-status="{{ $item->id }}">{!! getStatusBadge($item->status) !!}</span></td>

                                            <td class="actions{{ $item->id }}">
                                                @if ($today_search == $item->student_date)
                                                    @if ($item->status == '1')
                                                        <a type="button" class="btn btn-label-primary w-27 enter_class"
                                                            data-session_id="{{ $item->id }}"
                                                            href="{{ meating_link($item->teacher_id) }}">Enter</a>
                                                    @endif
                                                    @if ($item->status == '2' or $item->status == '10')
                                                        <a type="button" class="btn btn-label-primary enter_class"
                                                            data-session_id="{{ $item->id }}"
                                                            href="{{ meating_link($item->teacher_id) }}">Enter Again</a>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8">
                                                <div class="alert alert-danger">No group sessions today</div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    {{-- @section('content')
    <!-- Hoverable Table rows -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="demo-inline-spacing">Today's Classes</h5>
                <form action="" method="GET">
                    <div class="col-4 d-flex">
                        <div class="input-group">
                            <div class="input-group-text"> Date </div>
                            <input type="date" name="date" value="{{ $today }}" placeholder="MM/DD/YYYY"
                                class="basicFlatpickr form-control">
                        </div>
                        <button type="submit" class="btn btn-label-primary ms-2">Search</button>
                    </div>
                </form>

            </div>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Class Date</th>
                                <th>Class Time</th>
                                <th>Student Name</th>
                                <th>Teacher Name</th>
                                <th>Course Name</th>
                                <th>Subscription</th>
                                <th>Class Status</th>
                                <th>History</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($sname as $item)
                                <tr>
                                    <td>{{ date('Y-m-d', strtotime($item->student_date)) }}</td>
                                    <td>{{ date('g:i A', strtotime($item->student_time)) }}</td>
                                    <td>{{ student_name($item->student_id) }}</td>
                                    <td>{{ teacher_name($item->teacher_id) }}</td>
                                    <td>
                                        {{ course_name($item->active_course_id) }}
                                        <div>
                                            <small>Duration <span class="badge bg-primary">({{ $item->duration }}) m</span></small>
                                        </div>
                                    </td>

                                    <td>{!! hours_left($item->member_course_id, $item->type)!!}</td>

                                    <td><span data-status="{{ $item->id }}">{!! getStatusBadge($item->status) !!}</span></td>


                                    <td><a href="{{ route('student.history', $item->student_id) }}" title="View Notes"
                                            class="ms-2" >View</a></td>
                                    <td class="actions{{ $item->id }}">
                                        @if ($today_search == $item->student_date)
                                            @if ($item->status == '1')

                                            <a type="button" class="btn btn-label-primary enter_class"
                                                data-session_id="{{ $item->id }}"
                                                href="{{ meating_link($item->teacher_id) }}">Enter</a>
                                            <a type="button" class="btn btn-label-secondary cancel__btn"
                                                data-bs-toggle="modal" data-bs-target="#modalTop"
                                                data-class_date="{{ $item->student_date }}"
                                                data-class_time="{{ $item->student_time }}"
                                                data-teacher_id="{{ $item->teacher_id }}"
                                                data-class_id="{{ $item->id }}">Cancel</a>
                                            @endif
                                            @if ($item->status == '2' or $item->status == '10')
                                                    <a type="button" class="btn btn-label-primary enter_class"
                                                       data-session_id="{{ $item->id }}"
                                                       href="{{ meating_link($item->teacher_id) }}">Enter Again</a>
                                                 @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--/ Hoverable Table rows -->


    <!-- Modal -->
    <div class="modal modal-top fade" id="modalTop" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" id="cancel_form__request" action="" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTopTitle">Request Cancel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <input type="hidden" name="class_id" class="class_id_form_add_queue">
                <input type="hidden" name="teacher_id" class="teacher_id_form_form_cancel">

                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-4 ">
                        <div class="input-group">
                            <div class="input-group-text">
                                <input name="type" id="reschedual" class="form-check-input changeOption" value="0"
                                    type="radio">
                                <label for="reschedual" class="h6 ms-2 mb-0 ">Reschedule Class</label>
                            </div>
                        </div>
                        <div class="input-group">
                            <div class="input-group-text">
                                <input id="automakup" name="type" class="form-check-input changeOption" value="1"
                                    type="radio" checked>

                                <label for="automakup" class="h6 ms-2 mb-0 ">
                                    Auto Make-up Class
                                    <small class="d-block" style="font-size: 11px">This option will add new session in end
                                        of course</small>
                                </label>
                            </div>
                        </div>

                    </div>

                    <div style="display: none;" class="markClassClass__parent">
                        <label class="fw-bolder mt-3">Select new date and time</label>
                        <div class="d-flex justify-content-between">
                            <input type="date" placeholder="MM/DD/YYYY" id="reschadualData"
                                class="form-control basicFlatpickr_scheduaal" name="date">
                            <small class="text-danger" id="dateErrors"></small>
                            <input type="time" id="reschadualTime"
                                class="form-control our_time_picker flatpickr-input  ms-2" placeholder="HH:MM"
                                name='time'>
                            <small class="text-danger" id="timeErrors"></small>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary modalCancel"
                        data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-label-primary">Send</button>
                </div>
            </form>
        </div>
    </div>
@endsection --}}

    @section('scripts')
        <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
        <script src="{{ asset('assets/js/moment.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
        {{-- <script src="{{ asset('storage/assets/js/app-academy-dashboard.js') }}"></script> --}}
        <script src="{{ asset('assets/own.js') }}"></script>
        <script>
            $(function() {

                $('.basicFlatpickr').flatpickr({
                    mode: 'range',
                    defaultDate: {!! $today !!}
                });
                $('.basicFlatpickr_scheduaal').flatpickr();
                $('.our_time_picker').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                })

                $('.enter_class').on('click', function(e) {
                    var session_class_id = $(this).data('session_id');
                    var check = $(this).data('check');

                    $.ajax({
                        url: link + '/student/enter-class',
                        method: 'post',
                        data: {
                            "class_id": session_class_id,
                            "_token": "{{ csrf_token() }}",
                        },
                        success: function(respo) {
                            if (respo.status == "2") {
                                // is wating
                                var elementsWithStatus1 = $('[data-status="' + session_class_id +
                                    '"]');
                                elementsWithStatus1.find('span:first').remove();
                                elementsWithStatus1.prepend(
                                    '<span class="badge bg-info">Wating</span>')

                            }

                            if (respo.status == "10") {
                                // is running
                                var elementsWithStatus1 = $('[data-status="' + session_class_id +
                                    '"]');
                                elementsWithStatus1.find('span:first').remove();
                                elementsWithStatus1.prepend(
                                    '<span class="badge bg-info">Running</span>')

                            }
                            $('.actions' + session_class_id).html('').append(`
                                                <a type='button' class='btn btn-label-info enter_class' target='_blank'
                                                    data-session_id='` + session_class_id + `' data-check='ture'
                                                    href='` + respo.link_class + `'><i
                                                        class='bx bx-door-open me-1'></i> Enter again</a>

                                                `);




                        },


                    })
                })


                $('.cancel__btn').on('click', function(e) {
                    var session_class_id = $(this).data('class_id');
                    var session_teacher_id = $(this).data('teacher_id');
                    $('.class_id_form_add_queue').val(session_class_id);
                    $('.teacher_id_form_form_cancel').val(session_teacher_id);
                    var classDate = $(this).data('class_date');
                    var ClassTime = $(this).data('class_time');
                    $('#reschadualData').val(classDate);
                    var convertedTime = moment(ClassTime, "HH:mm").format("HH:mm");
                    $('#reschadualTime').val(convertedTime);
                })

                $('#cancel_form__request').on('submit', function(e) {
                    e.preventDefault();
                    var route = "/student/cancel-request-form";
                    var form = "cancel_form__request";
                    var element = "textqueue";
                    var input = "textqueue";
                    var formData = new FormData($('#' + form)[0]);
                    var sttstt = '0';
                    $.ajax({
                        url: link + route,
                        method: 'post',
                        enctype: 'multipart/form-data',
                        data: formData,
                        processData: false,
                        contentType: false,
                        cache: false,
                        beforeSend: function() {

                            $('.sbmit_btn_form_data').html(
                                `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                            );

                        }, // before
                        success: function(data) {
                            if (data.status == "1") {
                                Swal.fire({
                                    title: 'Done !',
                                    text: data.msg,
                                    icon: 'success',
                                    padding: '2em'
                                })
                                $('.' + input).val('');
                                $('.' + element).html('');
                                $('.sbmit_btn_form_data').html(`Save changes`);

                                $('.modalCancel').click();
                                var session_class_id = $('.class_id_form_add_queue').val();
                                var elementsWithStatus1 = $('[data-status="' + session_class_id +
                                    '"]');
                                elementsWithStatus1.find('span:first').remove();
                                elementsWithStatus1.prepend(
                                    '<span class="badge bg-danger">cancel</span>')



                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: data.msg,
                                    icon: 'error',
                                    padding: '2em'
                                })
                                $('.sbmit_btn_form_data').html(`Save changes`);

                            }

                        }, // success
                        error: function(data) {
                            $('.' + element).html('');
                            var response = JSON.parse(data.responseText);

                            Swal.fire({
                                title: 'Error',
                                text: data.msg,
                                icon: 'error',
                                padding: '2em'
                            })
                            $('.sbmit_btn_form_data').html(`Save changes`);

                            $.each(response.errors, function(key, val) {
                                $("#" + key + "Errors").text(val);
                            })

                        }
                    }); // ajax


                    // anotherFunction();
                })
                $('.changeOption').on('click', function(e) {
                    $('.markClassClass__parent').toggle();
                });
            })
        </script>
    @endsection
