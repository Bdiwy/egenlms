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
                                <h4 class="text-primary mb-0">{{ $data[0] }}</h4>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="bg-label-info p-2 rounded">
                                <i class="bx bx-bulb bx-sm"></i>
                            </span>
                            <div class="content-right">
                                <p class="mb-0">Remaining Hours</p>

                                    @php
                                    use App\Models\Student;
                                    $parent =Student::find(Auth::guard('student')->user()->id);
                                    @endphp
                                    @if($parent->course_type=='2')
                                    <h4 class="text-info mb-0">  {{ $data[0] - $data[2] }}</h4>
                                    @else
                                    <h4 class="text-info mb-0">  {{ $data[1] }}</h4>
                                    @endif

                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="bg-label-warning p-2 rounded">
                                <i class="bx bx-check-circle bx-sm"></i>
                            </span>
                            <div class="content-right">
                                <p class="mb-0">Hours Taken</p>
                                <h4 class="text-warning mb-0">{{ $data[2] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 ps-md-3 ps-lg-5 pt-3 pt-md-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div>
                                <h5 class="mb-2">Time Spendings</h5>
                            </div>
                            <div class="time-spending-chart">
                                <h3 class="mb-2">{{ $data[2] }}<span class="text-muted">/</span>
                                    {{ $data[0] }}<span class="text-muted">h</span>
                                </h3>
                                <p class="mb-1">Remaining</p>
                                @if($parent->course_type=='2')
                                    @if ( $data[0] - $data[2]  < $data[0] / 2)
                                        <span class="badge bg-label-danger">{{ $data[0] - $data[2] }} h</span>
                                    @else
                                        <span class="badge bg-label-success">{{ $data[0] - $data[2] }} h</span>
                                    @endif
                                @else
                                    @if ($data[1] < $data[0] / 2)
                                        <span class="badge bg-label-danger">{{  $data[1] }} h</span>
                                    @else
                                        <span class="badge bg-label-success">{{ $data[1] }} h</span>
                                    @endif
                                @endif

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
                                @forelse ($data[3] as $item)
                                    <tr>
                                        <td>{{ date('g:i A', strtotime($item->student_time)) }}</td>
                                        <td>{{ student_name($item->student_id) }}</td>
                                        <td>{{ teacher_name($item->teacher_id) }}</td>

                                        <td><span
                                                data-status="{{ $item->id }}">{!! getStatusBadge($item->status) !!} </span>
                                        </td>

                                        <td class="actions{{ $item->id }}">
                                            @if ($today_search->format('Y-m-d') == $item->student_date)
                                                @if (($item->status == '1' or $item->status == '2') && is_null($item->s_start_at))
                                                    <a type="button" class="btn btn-label-primary w-27 enter_class"
                                                       data-session_id="{{ $item->id }}"
                                                       href="{{ route('student.session.classRoom', [base64_encode($item->id), '1']) }}">Enter</a>
                                                @endif
                                                @if (($item->status == '2' or $item->status == '10') and !is_null($item->s_start_at))
                                                    <a type="button" class="btn btn-label-primary enter_class"
                                                       data-session_id="{{ $item->id }}"
                                                       href="{{ route('student.session.classRoom', [base64_encode($item->id), '1']) }}">Enter
                                                        Again</a>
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
                                                <img src="{{ $image }}" alt="Avatar" class="rounded-circle"/>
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
        @if (COUNT($data[4])>0)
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
                                    @forelse ($data[4] as $item)
                                        <tr>
                                            <td>{{ date('g:i A', strtotime($item->student_time)) }}</td>
                                            <td>
                                                <div class="badge bg-label-dark mb-1">Group</div>
                                            </td>
                                            <td>{{ teacher_name($item->teacher_id) }}</td>

                                            <td><span
                                                    data-status="{{ $item->id }}">{!! getStatusBadge($item->status) !!}</span>
                                            </td>

                                            <td class="actions{{ $item->id }}">
                                                @if ($item->status == '1' or (($item->status == '2' or $item->status == '10') and is_null($item->s_start_at)))
                                                    <a type="button" class="btn btn-label-primary w-27 enter_class"
                                                       data-session_id="{{ $item->id }}"
                                                       href="{{ route('student.session.classRoom', [base64_encode($item->id), '1']) }}">Enter</a>
                                                @endif
                                                @if (($item->status == '2' or $item->status == '10') and !is_null($item->s_start_at))
                                                    <a type="button" class="btn btn-label-primary enter_class"
                                                       data-session_id="{{ $item->id }}"
                                                       href="{{ route('student.session.classRoom', [base64_encode($item->id), '1']) }}">Enter
                                                        Again</a>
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
        @endif
    </div>



@endsection
@section('scripts')
            <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
            <script
                src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
            <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
            <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
            <script src="{{ asset('assets/js/moment.js') }}"></script>
            <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
            <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
            <script src="{{ asset('storage/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
            <script>
                'use strict';

                // Hour pie chart

                (function () {
                    let labelColor, headingColor, borderColor;

                    if (isDarkStyle) {
                        labelColor = config.colors_dark.textMuted;
                        headingColor = config.colors_dark.headingColor;
                        borderColor = config.colors_dark.borderColor;
                    } else {
                        labelColor = config.colors.textMuted;
                        headingColor = config.colors.headingColor;
                        borderColor = config.colors.borderColor;
                    }

                    // Donut Chart Colors
                    const chartColors = {
                        donut: {
                            series1: '#71dd37e8',
                            series2: '#71dd37bf',
                            series3: config.colors.success,
                            series4: '#71dd3799',
                            series5: '#71dd3766',
                            series6: '#71dd3733'
                        }
                    };

                    const leadsReportChartEl = document.querySelector('#leadsReportChart'),
                        leadsReportChartConfig = {
                            chart: {
                                height: 157,
                                width: 130,
                                parentHeightOffset: 0,
                                type: 'donut'
                            },
                            labels: ['Remaining', 'Taken'],
                            series: [
                                @if($parent->course_type == '2')
                                    {{ $data[0] - $data[2] }}
                                    @else
                                    {{ $data[1] }}
                                @endif, {{ $data[2] }}],
                            colors: [
                                chartColors.donut.series1,
                                chartColors.donut.series2,
                            ],
                            stroke: {
                                width: 0
                            },
                            dataLabels: {
                                enabled: false,
                                formatter: function (val, opt) {
                                    return val + 'h';
                                }
                            },
                            legend: {
                                show: false
                            },
                            tooltip: {
                                theme: false
                            },
                            grid: {
                                padding: {
                                    top: 0
                                }
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '75%',
                                        labels: {
                                            show: true,
                                            value: {
                                                fontSize: '1.5rem',
                                                fontFamily: 'Public Sans',
                                                color: headingColor,
                                                fontWeight: 500,
                                                offsetY: -15,
                                                formatter: function (val) {
                                                    return val + 'h';
                                                }
                                            },
                                            name: {
                                                offsetY: 20,
                                                fontFamily: 'Public Sans'
                                            },
                                            total: {
                                                show: true,
                                                fontSize: '.7rem',
                                                label: 'Total',
                                                color: labelColor,
                                                formatter: function (w) {
                                                    return '{{ $data[0] }}h';
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        };
                    if (typeof leadsReportChartEl !== undefined && leadsReportChartEl !== null) {
                        const leadsReportChart = new ApexCharts(leadsReportChartEl, leadsReportChartConfig);
                        leadsReportChart.render();
                    }


                    // datatable

                    // Variable declaration for table
                    var dt_academy_course = $('.datatables-academy-course'),
                        logoObj = {
                            angular: '<span class="badge bg-label-danger p-2"><i class="bx bxl-angular fs-3"></i></span>',
                            figma: '<span class="badge bg-label-warning p-2"><i class="bx bxl-figma fs-3"></i></span>',
                            react: '<span class="badge bg-label-info p-2"><i class="bx bxl-react fs-3"></i></span>',
                            art: '<span class="badge bg-label-success p-2"><i class="bx bxs-color fs-3"></i></span>',
                            fundamentals: '<span class="badge bg-label-primary p-2"><i class="bx bx-diamond fs-3"></i></span>'
                        };

                    // orders datatable
                    if (dt_academy_course.length) {
                        var dt_course = dt_academy_course.DataTable({
                            ajax: assetsPath + 'json/app-academy-dashboard.json', // JSON file to add data
                            columns: [
                                // columns according to JSON
                                {
                                    data: ''
                                },
                                {
                                    data: 'id'
                                },
                                {
                                    data: 'course name'
                                },
                                {
                                    data: 'time'
                                },
                                {
                                    data: 'progress'
                                },
                                {
                                    data: 'status'
                                }
                            ],
                            columnDefs: [{
                                // For Responsive
                                className: 'control',
                                searchable: false,
                                orderable: false,
                                responsivePriority: 2,
                                targets: 0,
                                render: function (data, type, full, meta) {
                                    return '';
                                }
                            },
                                {
                                    // For Checkboxes
                                    targets: 1,
                                    orderable: false,
                                    searchable: false,
                                    checkboxes: true,
                                    render: function () {
                                        return '<input type="checkbox" class="dt-checkboxes form-check-input">';
                                    },
                                    checkboxes: {
                                        selectAllRender: '<input type="checkbox" class="form-check-input">'
                                    }
                                },
                                {
                                    // order number
                                    targets: 2,
                                    responsivePriority: 2,
                                    render: function (data, type, full, meta) {
                                        var $logo = full['logo'];
                                        var $course = full['course'];
                                        var $user = full['user'];
                                        var $image = full['image'];
                                        if ($image) {
                                            // For Avatar image
                                            var $output =
                                                '<img src="' + assetsPath + 'img/avatars/' + $image +
                                                '" alt="Avatar" class="rounded-circle">';
                                        } else {
                                            // For Avatar badge
                                            var stateNum = Math.floor(Math.random() * 6);
                                            var states = ['success', 'danger', 'warning', 'info', 'dark',
                                                'primary', 'secondary'
                                            ];
                                            var $state = states[stateNum],
                                                $name = full['user'],
                                                $initials = $name.match(/\b\w/g) || [];
                                            $initials = (($initials.shift() || '') + ($initials.pop() || ''))
                                                .toUpperCase();
                                            $output = '<span class="avatar-initial rounded-circle bg-label-' +
                                                $state + '">' + $initials + '</span>';
                                        }
                                        // Creates full output for row
                                        var $row_output =
                                            '<div class="d-flex align-items-center">' +
                                            '<span class="me-3">' +
                                            logoObj[$logo] +
                                            '</span>' +
                                            '<div>' +
                                            '<a class="text-heading text-truncate fw-medium mb-2 text-wrap" href="app-academy-course-details.html">' +
                                            $course +
                                            '</a>' +
                                            '<div class="d-flex align-items-center mt-1">' +
                                            '<div class="avatar-wrapper me-2">' +
                                            '<div class="avatar avatar-xs">' +
                                            $output +
                                            '</div>' +
                                            '</div>' +
                                            '<span class="text-nowrap">' +
                                            $user +
                                            '</span>' +
                                            '</div>' +
                                            '</div>' +
                                            '</div>';
                                        return $row_output;
                                    }
                                },
                                {
                                    targets: 3,
                                    responsivePriority: 3,
                                    render: function (data, type, full, meta) {
                                        var duration = moment.duration(data);
                                        var Hs = Math.floor(duration.asHours());
                                        var minutes = Math.floor(duration.asMinutes()) - Hs * 60;
                                        var formattedTime = Hs + 'h ' + minutes + 'm';
                                        return '<span class="fw-medium text-nowrap">' + formattedTime +
                                            '</span>';
                                    }
                                },
                                {
                                    // progress
                                    targets: 4,
                                    render: function (data, type, full, meta) {
                                        var $status_number = full['status'];
                                        var $average_number = full['number'];

                                        return (
                                            '<div class="d-flex align-items-center gap-3">' +
                                            '<p class="fw-medium mb-0">' +
                                            $status_number +
                                            '</p>' +
                                            '<div class="progress w-100" style="height: 8px;">' +
                                            '<div class="progress-bar" style="width: ' +
                                            $status_number +
                                            '" aria-valuenow="' +
                                            $status_number +
                                            '" aria-valuemin="0" aria-valuemax="100"></div>' +
                                            '</div>' +
                                            '<small class="text-muted">' +
                                            $average_number +
                                            '</small></div>'
                                        );
                                    }
                                },
                                {
                                    // status
                                    targets: 5,
                                    render: function (data, type, full, meta) {
                                        var $user_number = full['user_number'];
                                        var $note = full['note'];
                                        var $view = full['view'];

                                        return (
                                            '<div class="d-flex align-items-center justify-content-between">' +
                                            '<div class="w-px-50 d-flex align-items-center">' +
                                            '<i class="bx bx-user bx-xs me-2 text-primary"></i>' +
                                            $user_number +
                                            '</div>' +
                                            '<div class="w-px-50 d-flex align-items-center">' +
                                            '<i class="bx bx-book-open bx-xs me-2 text-info" ></i>' +
                                            $note +
                                            '</div>' +
                                            '<div class="w-px-50 d-flex align-items-center">' +
                                            '<i class="bx bx-video bx-xs me-2 text-danger" ></i>' +
                                            $view +
                                            '</div>' +
                                            '</div>'
                                        );
                                    }
                                }
                            ],
                            order: [
                                [2, 'desc']
                            ],
                            dom: '<"card-header flex-column flex-md-row"<"head-label text-center">f' +
                                '>t' +
                                '<"row mx-4"' +
                                '<"col-sm-6 col-12 text-center text-xl-start pb-2 pb-xl-0 px-0"i>' +
                                '<"col-sm-6 col-12 d-flex justify-content-center justify-content-xl-end px-0"p>' +
                                '>',
                            lengthMenu: [5],
                            language: {
                                sLengthMenu: '_MENU_',
                                search: '',
                                searchPlaceholder: 'Course'
                            },
                            // Buttons with Dropdown

                            // For responsive popup
                            responsive: {
                                details: {
                                    display: $.fn.dataTable.Responsive.display.modal({
                                        header: function (row) {
                                            var data = row.data();
                                            return 'Details of ' + data['order'];
                                        }
                                    }),
                                    type: 'column',
                                    renderer: function (api, rowIdx, columns) {
                                        var data = $.map(columns, function (col, i) {
                                            return col.title !==
                                            '' // ? Do not show row in modal popup if title is blank (for check box)
                                                ?
                                                '<tr data-dt-row="' +
                                                col.rowIndex +
                                                '" data-dt-column="' +
                                                col.columnIndex +
                                                '">' +
                                                '<td>' +
                                                col.title +
                                                ':' +
                                                '</td> ' +
                                                '<td>' +
                                                col.data +
                                                '</td>' +
                                                '</tr>' :
                                                '';
                                        }).join('');

                                        return data ? $('<table class="table"/><tbody />').append(data) : false;
                                    }
                                }
                            }
                        });
                        $('div.head-label').html('<h5 class="card-title mb-0 text-nowrap">Course you are taking</h5>');
                    }

                    // Delete Record
                    $('.datatables-orders tbody').on('click', '.delete-record', function () {
                        dt_course.row($(this).parents('tr')).remove().draw();
                    });

                    // Filter form control to default size
                    // ? setTimeout used for multilingual table initialization
                    setTimeout(() => {
                        $('.dataTables_filter .form-control').removeClass('form-control-sm');
                        $('.dataTables_length .form-select').removeClass('form-select-sm');
                    }, 300);
                })();
            </script>
            <script>
                $(function () {

                    $('.basicFlatpickr').flatpickr({
                        mode: 'range',
                        defaultDate: {!! $today !!}
                    });
                    $('.basicFlatpickr_scheduaal').flatpickr();
                    $('.our_time_picker').flatpickr({
                        enableTime: true,
                        noCalendar: true,
                    })


                    $('.cancel__btn').on('click', function (e) {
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

                    $('#cancel_form__request').on('submit', function (e) {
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
                            beforeSend: function () {

                                $('.sbmit_btn_form_data').html(
                                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                                );

                            }, // before
                            success: function (data) {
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
                            error: function (data) {
                                $('.' + element).html('');
                                var response = JSON.parse(data.responseText);

                                Swal.fire({
                                    title: 'Error',
                                    text: data.msg,
                                    icon: 'error',
                                    padding: '2em'
                                })
                                $('.sbmit_btn_form_data').html(`Save changes`);

                                $.each(response.errors, function (key, val) {
                                    $("#" + key + "Errors").text(val);
                                })

                            }
                        }); // ajax


                        // anotherFunction();
                    })
                    $('.changeOption').on('click', function (e) {
                        $('.markClassClass__parent').toggle();
                    });

                    $('.enter_class').on('click', function (e) {
                        e.preventDefault()
                        let enterLink = $(this).attr('href')
                        window.open(enterLink, "_blank");
                        location.reload()
                    })
                })
            </script>
@endsection
