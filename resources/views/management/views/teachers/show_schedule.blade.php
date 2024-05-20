@php
    use Carbon\Carbon;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">

    <style>
        td.selected {
            background-color: #ffc107 !important;
            /* Highlight selected cells */
        }
    </style>
    <style>
        td,
        th {
            padding: 0 !important;
            vertical-align: middle
        }
    </style>
@endsection
@section('content')

    <div class="col-12 mb-4">
        @include('management.components.header')
    </div>

    {{-- <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">

        @include('management.views.teachers.teacher_header')

    </div> --}}
    {{-- <div class="col-xl-8 col-lg-7 col-md-12 order-0 order-md-1"> --}}
    <div class="col-12">

        @include('management.views.teachers.teacher_nav')

        @php
            $student_counter = 0;
            $sessions_counter = 0;
            $students = [];
        @endphp
        @foreach ($teacher_schedule as $day)
            @foreach ($day as $hour)
                @if (isset($hour['student_name']))
                    @php
                        $sessions_counter++;
                        if (!in_array($hour['student_name'], $students)) {
                            $students[] = $hour['student_name'];
                            $student_counter++;
                        }
                    @endphp
                @endif
            @endforeach
        @endforeach
        <div class="badge bg-label-dark mb-3 d-flex justify-content-evenly">
            <div class="mb-2 mt-2 justify-content-evenly">
                <div class="badge bg-label-dark justify-content-center ms-5"
                    style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                    <div class="ms-2 mt-3 mb-3 me-2">
                        Teacher: <b style="font-size: medium">{{ $data->first_name }}</b>
                    </div>
                </div>
                <div class="badge bg-label-dark justify-content-center ms-5"
                    style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                    <div class="ms-2 mt-3 mb-3 me-2">
                        <b style="font-size: medium">{{ $sessions_counter }}</b> sessions per week
                    </div>
                </div>
                <div class="badge bg-label-dark justify-content-center ms-5"
                    style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                    <div class="ms-2 mt-3 mb-3 me-2">
                        <b style="font-size: medium">{{ $student_counter }}</b> different students
                    </div>
                </div>
                <div class="badge bg-label-dark justify-content-center ms-5 me-2"
                    style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                    <div class="ms-3 mt-3 mb-3 me-3">
                        <b style="font-size: small">Courses Statuses: </b>
                        <span class="badge ms-4 bg-success" style="display: inline-block; width: 2px; height:3px;"></span>
                        <span class="me-2" style="font-size: small">Active</span>
                        <span class="badge ms-1 bg-warning" style="display: inline-block; width: 2px; height:3px;"></span>
                        <span class="me-2" style="font-size: small">Active & Unpaid</span>
                        <span class="badge ms-1 bg-danger" style="display: inline-block; width: 2px; height:3px;"></span>
                        <span style="font-size: small">Inactive</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-bady">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>

                                @for ($i = 0; $i < 7; $i++)
                                    <th class="py-1 px-1 text-center">{{ day_name($i) }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $startTime = strtotime('23:45');
                                $previous_days = [];
                                $left_rowspans = 0;
                                $rowspans_map = [];
                                $spans = [
                                    'Saturday' => 1,
                                    'Sunday' => 1,
                                    'Monday' => 1,
                                    'Tuesday' => 1,
                                    'Wednesday' => 1,
                                    'Thursday' => 1,
                                    'Friday' => 1,
                                ];
                            @endphp
                            @for ($i = 0; $i < 96; $i++)
                                @php
                                    $hour = date('H:i', $startTime = strtotime('+15 minutes', $startTime));
                                    $counter = 0;
                                @endphp
                                <tr>
                                    <td class="text-nowrap text-center py-1 px-1">
                                        {{ date('h:i A', strtotime($hour)) }}
                                    </td>
                                    @foreach ($spans as $key => $value)
                                        @if ($value == 1)
                                            @if (!isset($teacher_schedule[$counter][$hour]['availability']))
                                                @php
                                                    $start_check_hour = strtotime('00:00');
                                                    if ($i == 0 and !isset($teacher_schedule[$counter][$hour])) {
                                                        for ($j = 89; $j <= 95; $j++) {
                                                            $hour_query = date(
                                                                'H:i',
                                                                $start_check_hour = strtotime(
                                                                    '-15 minutes',
                                                                    $start_check_hour,
                                                                ),
                                                            );
                                                            if (
                                                                isset(
                                                                    $teacher_schedule[($counter + 6) % 7][$hour_query],
                                                                )
                                                            ) {
                                                                $hour_rowspan =
                                                                    $teacher_schedule[($counter + 6) % 7][$hour_query][
                                                                        'duration'
                                                                    ] / 15;
                                                                $from_time = Carbon::parse($hour_query);
                                                                $to_time = Carbon::parse('23:45');
                                                                $diff_rowspans =
                                                                    $from_time->diffInMinutes($to_time) / 15 + 1;
                                                                $left_rowspans = $hour_rowspan - $diff_rowspans;
                                                                $course_status =
                                                                    $teacher_schedule[($counter + 6) % 7][$hour_query][
                                                                        'course_status'
                                                                    ];
                                                                switch ($course_status) {
                                                                    case '0':
                                                                        $class = 'danger';
                                                                        break;
                                                                    case '1':
                                                                        $class = 'success';
                                                                        break;
                                                                    case '2':
                                                                        $class = 'warning';
                                                                        break;
                                                                }
                                                                break;
                                                            }
                                                            $left_rowspans = 0;
                                                        }
                                                    } elseif (isset($teacher_schedule[$counter][$hour])) {
                                                        $rowspan = $teacher_schedule[$counter][$hour]['duration'] / 15;
                                                        $course_status =
                                                            $teacher_schedule[$counter][$hour]['course_status'];
                                                        switch ($course_status) {
                                                            case '0':
                                                                $class = 'danger';
                                                                break;
                                                            case '1':
                                                                $class = 'success';
                                                                break;
                                                            case '2':
                                                                $class = 'warning';
                                                                break;
                                                            default:
                                                                $class = 'dark';
                                                        }
                                                    }
                                                @endphp
                                            @endif
                                            @if (isset($teacher_schedule[$counter][$hour]))
                                                @if (isset($teacher_schedule[$counter][$hour]['availability']))
                                                    <td
                                                        class="text-center {{ $teacher_schedule[$counter][$hour]['availability'] ? 'bg bg-success' : 'bg bg-danger' }}">
                                                        {{ $teacher_schedule[$counter][$hour]['availability'] ? 'Available' : 'Not Available' }}
                                                    </td>
                                                @else
                                                    <td class="text-center" rowspan="{{ $rowspan }}">
                                                        <div class="dropdown d-block w-100 h-100">
                                                            <a class="btn btn-label-{{ $class }} d-block w-100 h-100"
                                                                href="javascript:" type="button"
                                                                @if ($i + $rowspan > 96) style="border-bottom-left-radius: 0; border-bottom-right-radius: 0;" @endif
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                {{ $teacher_schedule[$counter][$hour]['student_name'] }}
                                                                <span class="badge ms-1 bg-{{ $class }}"> (
                                                                    {{ $teacher_schedule[$counter][$hour]['duration'] }}
                                                                    min)</span>
                                                            </a>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item"
                                                                        href=" {{ route('management.members.show', $teacher_schedule[$counter][$hour]['student_id']) }}"><i
                                                                            class="bx bx-show me-2"></i> Show
                                                                        {{ $teacher_schedule[$counter][$hour]['student_name'] }}
                                                                        Details </a>
                                                                </li>
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('management.teacher.edit.schedual', $teacher_schedule[$counter][$hour]['course_id']) }}"><i
                                                                            class="bx bxs-edit me-2"></i> Edit course</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                    @php
                                                        $spans[$key] += $rowspan - 1;
                                                    @endphp
                                                @endif
                                            @elseif ($left_rowspans > 0)
                                                <td class="text-center" rowspan="{{ $left_rowspans }}">
                                                    <div class="dropdown d-block w-100 h-100">
                                                        <a class="btn btn-label-{{ $class }} d-block w-100 h-100"
                                                            href="javascript:" type="button"
                                                            style="border-top-left-radius: 0; border-top-right-radius: 0;"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            {{ $teacher_schedule[($counter + 6) % 7][$hour_query]['student_name'] }}
                                                            <span class="badge ms-1 bg-{{ $class }}"> (
                                                                {{ $teacher_schedule[($counter + 6) % 7][$hour_query]['duration'] }}
                                                                min)</span>
                                                        </a>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item"
                                                                    href=" {{ route('management.members.show', $teacher_schedule[($counter + 6) % 7][$hour_query]['student_id']) }}"><i
                                                                        class="bx bx-show me-2"></i> Show
                                                                    {{ $teacher_schedule[($counter + 6) % 7][$hour_query]['student_name'] }}
                                                                    Details </a>
                                                            </li>
                                                            <li><a class="dropdown-item"
                                                                    href="{{ route('management.teacher.edit.schedual', $teacher_schedule[($counter + 6) % 7][$hour_query]['course_id']) }}"><i
                                                                        class="bx bxs-edit me-2"></i> Edit course</a></li>
                                                        </ul>
                                                    </div>
                                                </td>
                                                @php
                                                    $spans[$key] += $left_rowspans - 1;
                                                    $left_rowspans = 0;
                                                @endphp
                                            @else
                                                <td class="text-center" id="{{ $i + day_code(substr($key, 0, 3)) * 96 }}">
                                                </td>
                                            @endif
                                        @else
                                            @php
                                                $rowspans_map[] = [$i + 1, day_code(substr($key, 0, 3)) + 1];
                                                $spans[$key]--;
                                            @endphp
                                        @endif
                                        @php
                                            $counter++;
                                        @endphp
                                    @endforeach
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="dropdown" id="dropdownButton">
        <button type="button" class="btn btn-label-primary btn-icon rounded-pill dropdown-toggle hide-arrow"
            style="box-shadow: 1px 1px 25px; border: none; width: 60px; height: 60px; padding: 10px 20px; border-radius: 50%; font-size: 20px; cursor: pointer; position: fixed; bottom: 20px; right: 20px;"
            data-bs-toggle="dropdown" aria-expanded="false"><i class='bx bx-plus-medical'></i>
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
            <a class="dropdown-item" href="{{ route('management.teacher.create.schedual', [$data->id]) }}">Create
                Course</a>
            <a class="dropdown-item" href="javascript:void(0);" id="editAvailabilityButton">Edit Availability</a>
        </div>
    </div>

    <div id="editAvailabilityForm" class="card"
        style="display: none; width: 220px; height:150px; position: fixed; bottom: 10px; right: 10px;">
        <div class="card-body">
            <select id="availabilitySelect" class="form-select mb-3"
                style="width: 120px; position: fixed; bottom: 70px; right: 60px;">
                <option value="6">Available</option>
                <option value="7">Not Available</option>
                <option value="8">Empty</option>
            </select>
            <button type="button" id="submitButton" class="btn btn-primary"
                style="position: fixed; bottom: 20px; right: 20px;">
                Submit
            </button>

            <button type="button" id="cancelButton" class="btn btn-danger"
                style="position: fixed; bottom: 20px; right: 130px;">
                Cancel
            </button>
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

    <script>
        $(function() {
            $('.students_form').on('submit', function(e) {
                $('.sbmit_btn').html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            })
            $('.basicFlatpickr').flatpickr();

            $('.timeFlatpickr').flatpickr({
                enableTime: true,
                noCalendar: true,
            });

            $('#parent_id').on('change', function(e) {
                e.preventDefault();
                var parentID = $(this).val();
                var token = $(this).data('token');
                $.ajax({
                    url: "{{ route('management.teacher.getFamilyDetails') }}",
                    method: 'post',
                    data: {
                        "_token": token,
                        "id": parentID,
                    },

                    beforeSend: function() {
                        $('#backData').html('<div class="loader"></div>');
                    },
                    success: function(data) {
                        if (data.status == '1') {
                            $('#available_hours_count').val(data.msg.available_hours_count);
                            //     // $('#available_hours_count').attr('max', data.msg.available_hours_count);
                            $('.available_hours_count').html(data.msg.available_hours_count);
                            $('#student_id').html(data.msg.children);
                            //     console.log(data.msg.hours);
                            if (data.msg.hours) {
                                $('#Hours_Coures').removeClass('d-none');
                            }

                        }
                    },

                })
            });
            // const button = document.getElementById('kt_docs_sweetalert_html');

        });

        document.addEventListener("DOMContentLoaded", function() {
            // Get radio buttons and corresponding forms
            const radioButtons = document.querySelectorAll('input[name="t_hour_rate_type"]');

            // Add event listener to each radio button
            radioButtons.forEach(function(radioButton) {
                radioButton.addEventListener('change', function() {
                    if (radioButton.value === '0') {
                        $('#t_hour_rate').val({{ $data->hour_rate }});
                        $('#t_hour_rate').prop('disabled', true);
                    } else if (radioButton.value === '1') {
                        $('#t_hour_rate').prop('disabled', false);
                    }
                });
            });

            document.getElementById('students_form').addEventListener('submit', function(event) {
                // Create a hidden input field and set its value to the disabled input field's value
                $('<input>').attr({
                    type: 'hidden',
                    name: 's_hour_rate',
                    value: $('#s_hour_rate').val()
                }).appendTo('#students_form');
                $('<input>').attr({
                    type: 'hidden',
                    name: 't_hour_rate',
                    value: $('#t_hour_rate').val()
                }).appendTo('#students_form');
            });

            const teacherradioButtons = document.querySelectorAll('input[name="s_hour_rate_type"]');

            // Add event listener to each radio button
            teacherradioButtons.forEach(function(radioButton) {
                radioButton.addEventListener('change', function() {
                    if (radioButton.value === '0') {
                        const parent = document.getElementById("parent_id").value;
                        $.ajax({
                            url: link + "/management/get-parent-hour-rate",
                            method: "GET",
                            data: {
                                'parent_id': parent
                            },
                            success: function(data) {
                                $('#s_hour_rate').val(data.hour_rate)
                            }
                        })
                        $('#s_hour_rate').prop('disabled', true);
                    } else if (radioButton.value === '1') {
                        $('#s_hour_rate').prop('disabled', false);
                    }
                });
            });

            $('#parent_id').on('change', function(e) {
                const parent_value = document.getElementsByName('s_hour_rate_type');
                parent_value.forEach(function(radioButton) {
                    if (radioButton.checked && radioButton.value === "0") {
                        const parent = document.getElementById("parent_id").value;
                        $.ajax({
                            url: link + "/management/get-parent-hour-rate",
                            method: "GET",
                            data: {
                                'parent_id': parent
                            },
                            success: function(data) {
                                $('#s_hour_rate').val(data.hour_rate)
                            }
                        })
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            let selectedCells = [];
            var rowspansMap = {!! json_encode($rowspans_map) !!};

            // Handle table cell clicks
            function handleTableCellClick() {
                $('td').click(function() {
                    if ($(this).text().trim() === '' || $(this).text().trim() == "Available" || $(this)
                        .text().trim() == "Not Available") {
                        $(this).toggleClass('selected');

                        const rowIndex = $(this).parent().index();
                        const colIndex = $(this).index();

                        var count = 0;
                        rowspansMap.forEach(function(item) {
                            if (item[1] <= colIndex && item[0] === rowIndex + 1) {
                                count++;
                            }
                        });
                        const cellIndex = (colIndex - 1) * 96 + rowIndex + count * 96;

                        if (colIndex > 0) {
                            if ($(this).hasClass('selected')) {
                                selectedCells.push(cellIndex);
                            } else {
                                selectedCells = selectedCells.filter(index => index !== cellIndex);
                            }
                        }
                    }
                });
            }

            // Handle Edit Availability button click
            $('#editAvailabilityButton').click(function() {
                $('#dropdownButton').hide();
                $('#editAvailabilityForm').show();
                // Attach click event handler for table cells
                handleTableCellClick();
            });

            // Handle Submit button click
            $('#submitButton').click(function() {
                if (selectedCells.length > 0) {
                    const availability = $('#availabilitySelect').val();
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
                            $.ajax({
                                url: "{{ route('management.teachers.schedule.update_availability', $data->id) }}",
                                method: "POST",
                                data: {
                                    selectedCells: JSON.stringify(
                                        selectedCells), // Convert array to JSON string
                                    availability: availability,
                                    _token: "{{ csrf_token() }}"
                                },
                                beforeSend: function() {
                                    // Optionally show a loading indicator
                                },
                                success: function(data) {
                                    if (data.status === 1) {
                                        Swal.fire({
                                            title: "Success",
                                            html: "Successfully Updated Availability!",
                                            icon: "success",
                                            buttonsStyling: false,
                                        });

                                        let availabilityClass = "";
                                        let availabilityText = "";

                                        if (availability == '6') {
                                            availabilityClass = 'bg bg-success';
                                            availabilityText = 'Available';
                                        } else if (availability ==
                                            '7') {
                                            availabilityClass = 'bg bg-danger';
                                            availabilityText = 'Not Available';
                                        }

                                        selectedCells.forEach(cellIndex => {
                                            $('#' + cellIndex).attr('class',
                                                `text-center ${availabilityClass}`
                                            ).text(availabilityText);
                                        });

                                        // Clear selected cells
                                        selectedCells = [];
                                        // Reset UI
                                        $('td').removeClass('selected');

                                        // Hide form and show dropdown button
                                        $('#editAvailabilityForm').hide();
                                        $('#dropdownButton').show();
                                    } else if (data.status === -1) {
                                        Swal.fire({
                                            title: "Error",
                                            html: data.msg,
                                            icon: "error",
                                            buttonsStyling: false,
                                        });
                                    } else {
                                        Swal.fire({
                                            title: "Error",
                                            html: "Something Unexpected happened, try again later",
                                            icon: "error",
                                            buttonsStyling: false,
                                        });
                                    }
                                },
                                error: function(xhr, status, error) {
                                    // Handle error cases
                                }
                            });
                        }
                    });
                }
                $('td').off('click');
            });


            // Handle Cancel button click
            $('#cancelButton').click(function() {
                // Reset UI
                $('td.selected').removeClass('selected');
                selectedCells = [];
                $('td').off('click');
                // Hide form and show dropdown button
                $('#editAvailabilityForm').hide();
                $('#dropdownButton').show();
            });
        });
    </script>
@endsection
