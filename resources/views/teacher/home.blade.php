@extends('teacher.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">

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
                        <h3>Welcome back, {{ Auth::guard('teacher')->user()->first_name }} 👋🏻</h3>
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
                                <h4 class="text-primary mb-0">{{ $teacher_data[3] }}</h4>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="bg-label-info p-2 rounded">
                                <i class="bx bx-bulb bx-sm"></i>
                            </span>
                            <div class="content-right">
                                <p class="mb-0">Remaining Hours</p>
                                <h4 class="text-info mb-0">{{ $teacher_data[4] }}</h4>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="bg-label-warning p-2 rounded">
                                <i class="bx bx-check-circle bx-sm"></i>
                            </span>
                            <div class="content-right">
                                <p class="mb-0">Hours Taken</p>
                                <h4 class="text-warning mb-0">{{ $teacher_data[5] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 ps-md-3 ps-lg-5 pt-3 pt-md-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div>
                                <h5 class="mb-2">Your Salary</h5>
                                <p class="mb-4">Salary til today</p>
                            </div>
                            <div class="time-spending-chart">
                                <h3 class="mb-2">{{ $teacher_data[1] }}<span
                                        class="ms-1 text-muted">{{ Auth::guard('teacher')->user()->currency }}</span>
                                </h3>
                                <div>
                                    <span class="badge bg-label-primary">Estimated: {{ $teacher_data[0] }}</span>
                                    <span class="badge bg-label-danger ms-3">Fines:
                                        {{ $teacher_data[2] }}{{ Auth::guard('teacher')->user()->currency }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Hour chart End  -->
        <!-- Topic and Instructors -->
        <div class="card">
            <div class="card-header">
                <h5 class="demo-inline-spacing">Today's Classes</h5>
                <form action="" method="GET">
                    <div class="d-flex col-4">
                        <div class="input-group">
                            <div class="input-group-text"> Date </div>
                            <input type="date" name="date" value="{{ $today }}" placeholder="MM/DD/YYYY"
                                class="basicFlatpickr form-control">
                        </div>
                        <button type="submit" class=" btn btn-label-primary ms-2">Search</button>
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

                                <th>Course Name</th>
                                <th>Class Status</th>
                                <th>Type</th>
                                <th>History</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($data as $item)
                                <tr>
                                    <td>{{ date('Y-m-d', strtotime($item->teacher_date)) }}</td>
                                    <td>{{ date('g:i A', strtotime($item->teacher_time)) }}</td>
                                    <td>
                                        @if ($item->type == '3')
                                            <span class="badge bg-label-dark">Group</span>
                                        @else
                                            {{ student_name($item->student_id) }}
                                        @endif
                                    </td>

                                    <td>
                                        {{ course_name($item->active_course_id) }}
                                        <div>
                                            <small>Duration <span class="badge bg-label-primary">({{ $item->duration }})
                                                    m</span></small>
                                        </div>
                                    </td>


                                    <td><span data-status="{{ $item->id }}">{!! getStatusBadge($item->status) !!}</span></td>
                                    <td>
                                        @if ($item->type == '1')
                                            <span class="badge bg-label-info">Session</span>
                                        @elseif ($item->type == '2')
                                            <span class="badge bg-label-warning">Trial</span>
                                        @else
                                            <span class="badge bg-label-dark">Group</span>
                                        @endif
                                    </td>

                                    <td>

                                        @if ($item->type == '3')
                                            --
                                        @else
                                            <a href="{{ route('teacher.history.lesson', $item->student_id) }}"
                                                title="View Notes" class="ms-2">View</a>
                                        @endif
                                    </td>
                                    <td class="actions{{ $item->id }}">
                                        @if ($today_search == $item->teacher_date)
                                            @if (Carbon\Carbon::parse($item->teacher_time, Auth::guard('teacher')->user()->timezone)->lessThan(
                                                    Carbon\Carbon::parse(now(Auth::guard('teacher')->user()->timezone))->addMinutes(5)) and
                                                    $item->status == '1')
                                                <a type='button' class='btn btn-label-info enter_class refresh-link'
                                                    target='_blank' data-session_id='{{ $item->id }}' data-check='ture'
                                                    href='{{ route('teacher.session.classRoom', [$item->id, '2']) }}'><i
                                                        class='bx bx-door-open me-1'></i> Enter</a>
                                                <a type="button" class="btn btn-label-secondary cancel__btn"
                                                    data-bs-toggle="modal" data-bs-target="#modalTop"
                                                    data-class_date="{{ $item->teacher_date }}"
                                                    data-class_time="{{ $item->teacher_time }}"
                                                    data-parent_id="{{ $item->parent_id }}"
                                                    data-class_id="{{ $item->id }}"><i class='bx bxs-user-x me-1'></i>
                                                    Cancel</a>
                                            @else
                                                @if ($item->status == '10' or $item->status == '2')
                                                    <a type='button' class='btn btn-label-info enter_class' target='_blank'
                                                        data-session_id='{{ $item->id }}' data-check='ture'
                                                        href='{{ route('teacher.session.classRoom', [$item->id, '2']) }}'><i
                                                            class='bx bx-door-open me-1'></i> Enter again</a>

                                                    <button type="button" class="endclass btn btn-label-success"
                                                        data-bs-toggle="modal" data-bs-target="#endclass"
                                                        data-session_id='{{ $item->id }}'>
                                                        <i class='bx bx-check me-1'></i> End class
                                                    </button>
                                                    <a type="button" class="btn btn-label-danger markasAbsent_teacher"
                                                        data-bs-toggle="modal" data-bs-target="#markasAbsent_teacher"
                                                        data-class_id="{{ $item->id }}">
                                                        <i class='bx bxs-user-x me-1'></i> Absent
                                                    </a>
                                                @else
                                                    <a type="button" class="btn btn-label-secondary cancel__btn"
                                                        data-bs-toggle="modal" data-bs-target="#modalTop"
                                                        data-class_date="{{ $item->teacher_date }}"
                                                        data-class_time="{{ $item->teacher_time }}"
                                                        data-parent_id="{{ $item->parent_id }}"
                                                        data-class_id="{{ $item->id }}"><i
                                                            class='bx bxs-user-x me-1'></i>
                                                        Cancel</a>
                                                @endif
                                            @endif


                                            @php $allowedValues = [3, 4, 5, 6, 7, 8, 9, 11]; @endphp
                                            @if (in_array($item->status, $allowedValues))
                                                {!! getStatusBadge($item->status) !!}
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


    <!-- Modal -->
    <div class="modal fade" id="modalTop" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" id="cancel_form__request" action="" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTopTitle">Request Cancel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <input type="hidden" name="class_id" class="class_id_form_add_queue">
                <input type="hidden" name="parent_id" class="parent_id_form_form_cancel">

                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-4 ">
                        <div class="input-group">
                            <div class="input-group-text">
                                <input name="type" id="reschedual" class="form-check-input changeOption"
                                    value="0" type="radio">
                                <label for="reschedual" class="h6 ms-2 mb-0 ">Reschedule Class</label>
                            </div>
                        </div>
                        <div class="input-group">
                            <div class="input-group-text">
                                <input id="automakup" name="type" class="form-check-input changeOption"
                                    value="1" type="radio" checked>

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
                    <button type="submit" class="stud_btn btn btn-label-primary">Send</button>
                </div>
            </form>
        </div>
    </div>


    <div class="modal fade" id="endclass" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" action="{{ route('teacher.classes.end') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="endclassTitle">End class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <input type="hidden" name="class_id" class="class_id_form_add_queue">

                <div class="modal-body">
                    <label for="">Summary <small class="text-danger">*</small></label>
                    <textarea name="summary" class="form-control" cols="30" rows="3" placeholder="Write summary of class"></textarea>
                    <label for="" class="mt-3">Homework <small class="text-danger">*</small></label>
                    <textarea name="homework" class="form-control" cols="30" rows="3" placeholder="What is homework?"></textarea>
                    <label for="" class="mt-3">Notes</label>
                    <textarea name="notes" class="form-control" cols="30" rows="3" placeholder="Any notes?"></textarea>
                    <label for="" class="mt-3">Upload files</label>
                    <input type="file" name="images[]" multiple class="form-control">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="stud_btn btn btn-label-primary">Submit </button>
                    <button type="button" class="btn btn-label-secondary modalCancel"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="markasAbsent_teacher" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content" action="{{ route('teacher.classes.absent') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="markasAbsent_teacherTitle">Mark class as absent</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <input type="hidden" name="class_id" class="class_id_form_add_queue">

                <div class="modal-body">
                    <label for="" class="mt-3">Upload video
                        {{-- <small class="text-danger"> *</small> --}}
                    </label>
                    <input type="file" name="video" class="form-control">
                    <small>The video file size must not exceed 10 MB.</small>
                    <label for="" class="mt-3 d-block">Notes</label>
                    <textarea name="notes" class="form-control" cols="30" rows="3" placeholder="Any notes?"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="stud_btn btn btn-label-primary">Submit </button>
                    <button type="button" class="btn btn-label-secondary modalCancel"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/app-academy-dashboard.js') }}"></script>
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

            $('form').on('submit', function(e) {
                $(this).find('button.stud_btn').html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            })

            // Enter class
            $('.enter_class').on('click', function(e) {
                var session_class_id = $(this).data('session_id');
                var check = $(this).data('check');

                $.ajax({
                    url: link + '/teacher/enter-class',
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

                                                <button type="button" class="endclass btn btn-label-success" data-bs-toggle="modal"
                                                    data-bs-target="#endclass" data-session_id='` + session_class_id + `'>
                                                    <i class='bx bx-check me-1'></i> End class
                                                </button>
                                                <a type="button" class="btn btn-label-danger markasAbsent_teacher" data-bs-toggle="modal"
                                                    data-bs-target="#markasAbsent_teacher"
                                                    data-class_id="` + session_class_id + `">
                                                    <i class='bx bxs-user-x me-1'></i> Absent
                                                </a>
                                                
                                                `);



                        location.reload();
                    },


                })
                /*
                document.addEventListener('DOMContentLoaded', function() {
                    const refreshLinks = document.querySelectorAll('.refresh-link');

                    refreshLinks.forEach(link => {
                        link.addEventListener('click', function(event) {
                            // Prevent the link from opening immediately
                            event.preventDefault();

                            // Open the link in a new tab/window
                            window.open(link.href, '_blank');

                            // Refresh the current page
                            location.reload();
                        });
                    });
                });*/
            })


            // end class
            $('.endclass').on('click', function(e) {
                var session_class_id = $(this).data('session_id');
                $('.class_id_form_add_queue').val(session_class_id);

            });

            // mark as absent
            $('.markasAbsent_teacher').on('click', function(e) {
                var session_class_id = $(this).data('class_id');
                $('.class_id_form_add_queue').val(session_class_id);

            });


            // Request Cancel
            $('.cancel__btn').on('click', function(e) {
                var session_class_id = $(this).data('class_id');
                var session_teacher_id = $(this).data('parent_id');
                $('.class_id_form_add_queue').val(session_class_id);
                $('.parent_id_form_form_cancel').val(session_teacher_id);
                var classDate = $(this).data('class_date');
                var ClassTime = $(this).data('class_time');
                $('#reschadualData').val(classDate);
                var convertedTime = moment(ClassTime, "HH:mm").format("HH:mm");
                $('#reschadualTime').val(convertedTime);
            })

            $('#cancel_form__request').on('submit', function(e) {
                e.preventDefault();
                var route = "/teacher/cancel-request-form";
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

                        $('.stud_btn').html(
                            `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                        );

                    }, // before
                    success: function(data) {
                        $('.stud_btn').html('').append('Save changes');

                        if (data.status == "1") {
                            Swal.fire({
                                title: 'Done !',
                                text: data.msg,
                                icon: 'info',
                                padding: '2em'
                            })
                            $('.' + input).val('');
                            $('.' + element).html('');

                            $('.modalCancel').click();
                            var session_class_id = $('.class_id_form_add_queue').val();
                            // var elementsWithStatus1 = $('[data-status="' + session_class_id +
                            //     '"]');
                            // elementsWithStatus1.find('span:first').remove();
                            // elementsWithStatus1.prepend(
                            //     '<span class="badge bg-danger">cancel</span>')



                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.msg,
                                icon: 'error',
                                padding: '2em'
                            });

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
                        $('.stud_btn').html(`Save changes`);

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
    <script></script>
    {!! $de !!}
@endsection
