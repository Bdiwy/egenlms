@php
    $headers = [
        $resource['action'] => '.index',
    ];
    $counter = 1;
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@section('content')
    <div class="layout-px-spacing">
        <div class="middle-content container-xxl p-0">
            @include('management.components.header')
            <div class="card mt-4">
                <div class="card-body">
                    {{ Form::model($item, ['method' => 'PATCH', 'route' => ['management.members.member_courses.updateActivatecourse', $parent_id, $item->id, $memberCourse->id], 'class' => 'students_form', 'id' => 'students_form', 'files' => false]) }}
                    <div class="box-body">


                        <div class="row">
                            <h4 class="fw-bolder text-center"> Schedule for Student :
                                <a
                                    href="{{ route('management.members.show', ['id' => $item->id]) }}">{{ $item->name }}</a>
                                <a
                                    href="{{ route('management.families.showy', ['id' => $parent->id]) }}">{{ $parent->first_name }}</a>
                                <div><span style="font-size: medium;">
                                        @if (is_null($parent->course_type))
                                            <span class="badge bg-danger">Not added</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                @if ($parent->course_type == 0)
                                                    Monthly
                                                @elseif($parent->course_type == 1)
                                                    Hourse per Course
                                                @else
                                                    Subscription
                                                @endif
                                            </span>
                                        @endif
                                    </span></div>

                            </h4>
                            @if ($parent->course_type == '2')
                                <h5 class="text-center">Available Hours Count <span class="badge bg-primary">
                                        {{ $available_hours_count }}</span>
                                </h5>
                            @elseif($parent->course_type == '0' or $parent->course_type == '1')
                                <h5 class="text-center">Courses Hours Count <span class="badge bg-primary">
                                        {{ $total_courses_hour_count }}</span>
                                </h5>
                            @endif
                            <div class="col-md-6">
                                @php
                                    if (isset($resource['action']) && $resource['action'] == 'Edit') {
                                        $hours_average = $memberCourse->total_hours;
                                        $available_hours_count += $memberCourse->total_hours;
                                    }
                                @endphp
                                @if (in_array($parent->course_type, [1, 2]))
                                    <label class="fw-bolder">Total Hours</label>
                                    {!! Form::number('suggested_total_hours', $hours_average, [
                                        'id' => 'age',
                                        'step' => '0.01',
                                        'required',
                                        'min' => '0',
                                        'class' => $errors->has('suggested_total_hours') ? 'form-control is-invalid' : 'form-control',
                                    ]) !!}
                                @endif

                                <label class="fw-bolder mt-3">Courses</label>
                                <select name="course_id" required
                                    class="form-select {{ $errors->has('course_id') ? ' is-invalid' : null }}">
                                    <option selected disabled>Choose Courses</option>
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}"
                                            @if (isset($resource['action']) && $resource['action'] == 'Edit') @if ($memberCourse->course_id == $course->id)
                                                    selected @endif
                                            @endif
                                            {{ old('course_id') == $course->id ? 'selected' : '' }}
                                            >{{ $course->name }}</option>
                                    @endforeach
                                </select>

                                <label class="fw-bolder mt-3">Teacher</label>
                                <select name="teacher_id" required id='teacher'
                                    class="form-select {{ $errors->has('teacher_id') ? ' is-invalid' : null }}">
                                    <option selected disabled>Choose teacher</option>
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->id }}"
                                            @if (isset($resource['action']) && $resource['action'] == 'Edit') @if ($memberCourse->teacher_id == $teacher->id)
                                                    selected @endif
                                        @else {{ old('teacher_id') == $teacher->id ? 'selected' : '' }} @endif
                                            > {{ $teacher->first_name }} {{ $teacher->last_name }}</option>
                                    @endforeach
                                </select>

                                <label class="fw-bolder mt-3">First session date </label> <small>(Choose the nearest day
                                    from the
                                    schedule)</small>
                                <div class="mb-10 fv-row col-12">
                                    <div class='input-group date' id='datetimepicker6'>
                                        <input type='date'
                                            class="basicFlatpickr form-control {{ $errors->has('start_date') ? ' is-invalid' : null }}"
                                            required name="start_date" placeholder="Date Time"
                                            @if (isset($resource['action']) && $resource['action'] == 'Edit') value="{{ $memberCourse->start_date }}"
                                               @else
                                                   value="{{ old('start_date') }}" @endif
                                            class="form-control" />
                                    </div>
                                </div>
                                <div class="">
                                    <label class="fw-bolder mt-3" for="s_hour_rate">Student Hour Rate</label>
                                    <div class="my-2">
                                        <div class="d-grid gap-1 mt-2 d-flex">
                                            <div class="form-check form-check-primary me-3">
                                                <input name="s_hour_rate_type" class="form-check-input" type="radio"
                                                    value="0" id="hour_rate_as_parent"
                                                    @if (isset($resource['action']) && $resource['action'] == 'Edit') @if (is_null($memberCourse->parent_hour_rate)) checked @endif
                                                @else checked @endif
                                                />
                                                <label class="form-check-label" for="hour_rate_as_parent">As Parent
                                                    Profile</label>
                                            </div>
                                            <div class="form-check form-check-primary me-3">
                                                <input name="s_hour_rate_type" class="form-check-input" type="radio"
                                                    value="1" id="hour_rate_custom"
                                                    @if (isset($resource['action']) && $resource['action'] == 'Edit') @if (!is_null($memberCourse->parent_hour_rate)) checked @endif
                                                    @endif />
                                                <label class="form-check-label" for="hour_rate_custom">Custom</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-10 fv-row col-12">
                                        <div class='input-group'>
                                            <input
                                                class="form-control {{ $errors->has('student_hour_rate') ? ' is-invalid' : null }}"
                                                id="s_hour_rate" type="number" required name="s_hour_rate" step=".001"
                                                @if (isset($resource['action']) && $resource['action'] == 'Edit') @if (is_null($memberCourse->parent_hour_rate)) value="{{ $parent->hour_rate }}"
                                                disabled @else value="{{ $memberCourse->parent_hour_rate }}" @endif
                                            @else value="{{ $parent->hour_rate }}" disabled @endif
                                            />
                                        </div>
                                    </div>

                                    <label class="fw-bolder mt-3" for="t_hour_rate">Teacher Hour Rate</label>
                                    <div class="my-2">
                                        <div class="d-grid gap-1 mt-2 d-flex">
                                            <div class="form-check form-check-primary me-3">
                                                <input name="t_hour_rate_type" class="form-check-input" type="radio"
                                                    value="0" id="hour_rate_as_teacher"
                                                    @if (isset($resource['action']) && $resource['action'] == 'Edit') @if (is_null($memberCourse->teacher_hour_rate)) checked @endif
                                                @else checked @endif
                                                />
                                                <label class="form-check-label" for="hour_rate_as_teacher">As Teacher
                                                    Profile</label>
                                            </div>
                                            <div class="form-check form-check-primary me-3">
                                                <input name="t_hour_rate_type" class="form-check-input" type="radio"
                                                    value="1" id="t_hour_rate_custom"
                                                    @if (isset($resource['action']) && $resource['action'] == 'Edit') @if (!is_null($memberCourse->teacher_hour_rate)) checked @endif
                                                    @endif />
                                                <label class="form-check-label" for="t_hour_rate_custom">Custom</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-10 fv-row col-12">
                                        <div class='input-group'>
                                            <input
                                                class="form-control {{ $errors->has('student_hour_rate') ? ' is-invalid' : null }}"
                                                id="t_hour_rate" type="number" required name="t_hour_rate" step=".001"
                                                @if (isset($resource['action']) && $resource['action'] == 'Edit') @if (is_null($memberCourse->teacher_hour_rate)) disabled
                                                @else value="{{ $memberCourse->teacher_hour_rate }}" @endif
                                            @else value="0" disabled @endif
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="fw-bolder mt-3">Course Edit Type</label>
                                    <div class="my-2">
                                        <div class="d-grid gap-1 mt-2 d-flex">
                                            <div class="form-check form-check-primary me-3">
                                                <input name="course_edit_type[]" class="form-check-input" type="checkbox"
                                                    value="0" id="course_edit_current" checked />
                                                <label class="form-check-label" for="course_edit_current">Current
                                                    Course</label>
                                            </div>
                                            <div class="form-check form-check-primary me-3">
                                                <input name="course_edit_type[]" class="form-check-input" type="checkbox"
                                                    value="1" id="course_edit_default" />
                                                <label class="form-check-label" for="course_edit_default">Default
                                                    Course</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                @if (isset($resource['action']) && $resource['action'] != 'Edit')
                                    <div class="input-group mt-3">
                                        <div class="input-group-text">
                                            <input class="form-check-input" type="checkbox" name="createInvoice"
                                                {{ !is_null(old('createInvoice')) ? 'checked' : '' }} value="1"
                                                id="flexCreateInvoice">
                                            <label class="form-check-label mt-1 ms-2" for="flexCreateInvoice">
                                                Create Invoice
                                            </label>
                                        </div>
                                    </div>
                                    <small>(use it when separated invoice)</small>
                                @endif

                            </div>

                            <div class="col-md-6">
                                <label class="fw-bolder">Select Schedule </label><span
                                    class="badge bg-primary ms-1 mb-1">Student
                                    Timezone</span>

                                @php
                                    if (isset($resource['action']) && $resource['action'] == 'Edit') {
                                        $data_schedule = json_decode($memberCourse->schedule, true);
                                        $edit = true;
                                    } elseif (
                                        isset($resource['action']) &&
                                        $resource['action'] == 'Approve Schedule Request'
                                    ) {
                                        $edit = true;
                                    } else {
                                        $edit = false;
                                        $data_schedule = [];
                                    }
                                @endphp

                                @if (count($data_schedule) > 0)
                                    <div class="source-item">
                                        <div data-repeater-list="schedule">

                                            @foreach ($data_schedule as $schedule_day)
                                                @php
                                                    $selected_day = day_code($schedule_day['value']);
                                                @endphp
                                                <div data-repeater-item class="input-group mb-4 repeater-wrapper">
                                                    <select class="form-control" name="value">
                                                        @for ($i = 0; $i < 7; $i++)
                                                            <option value="{{ day_name($i, 'short') }}"
                                                                @if ($i == $selected_day) selected @endif>
                                                                {{ day_name($i) }}</option>
                                                        @endfor
                                                    </select>
                                                    <input type="time" class="timeFlatpickr form-control"
                                                        name="time"
                                                        @if ($edit) value="{{ getTimeChecked($selected_day, $data_schedule) }}"
                                   @else
                                       value="{{ date('H:i', strtotime('12:00')) }}" @endif>

                                                    <select name="duration" required class="form-control">
                                                        <option @if (getDurationChecked($selected_day, $data_schedule) == '30') selected @endif
                                                            value="30">
                                                            30
                                                        </option>
                                                        <option @if (getDurationChecked($selected_day, $data_schedule) == '15') selected @endif
                                                            value="15">
                                                            15
                                                        </option>
                                                        <option @if (getDurationChecked($selected_day, $data_schedule) == '40') selected @endif
                                                            value="40">
                                                            40
                                                        </option>
                                                        <option @if (getDurationChecked($selected_day, $data_schedule) == '45') selected @endif
                                                            value="45">
                                                            45
                                                        </option>
                                                        <option @if (getDurationChecked($selected_day, $data_schedule) == '60') selected @endif
                                                            value="60">
                                                            60
                                                        </option>
                                                        <option @if (getDurationChecked($selected_day, $data_schedule) == '75') selected @endif
                                                            value="75">
                                                            75
                                                        </option>
                                                        <option @if (getDurationChecked($selected_day, $data_schedule) == '90') selected @endif
                                                            value="90">
                                                            90
                                                        </option>
                                                        <option @if (getDurationChecked($selected_day, $data_schedule) == '120') selected @endif
                                                            value="120">120
                                                        </option>
                                                        <option @if (getDurationChecked($selected_day, $data_schedule) == '150') selected @endif
                                                            value="150">150
                                                        </option>
                                                    </select>
                                                    <button type="button" data-repeater-delete
                                                        class="btn btn-danger">Remove</button>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" data-repeater-create class="btn btn-primary">Add
                                            Schedule</button>
                                    </div>
                                @else
                                    <div class="source-item">
                                        <div data-repeater-list="schedule">
                                            <div data-repeater-item class="input-group mb-4 repeater-wrapper">
                                                <select class="form-control" name="value">
                                                    @for ($i = 0; $i < 7; $i++)
                                                        <option value="{{ day_name($i, 'short') }}">{{ day_name($i) }}
                                                        </option>
                                                    @endfor
                                                </select>
                                                <input type="time" class="timeFlatpickr form-control" name="time"
                                                    value="{{ date('H:i', strtotime('12:00')) }}">
                                                <select name="duration" required class="form-control">
                                                    <option value="30">30</option>
                                                    <option value="15">15</option>
                                                    <option value="40">40</option>
                                                    <option value="45">45</option>
                                                    <option value="60">60</option>
                                                    <option value="75">75</option>
                                                    <option value="90">90</option>
                                                    <option value="120">120</option>
                                                    <option value="150">150</option>
                                                </select>
                                                <button type="button" data-repeater-delete
                                                    class="btn btn-danger">Remove</button>
                                            </div>
                                        </div>
                                        <button type="button" data-repeater-create class="btn btn-primary">Add
                                            Schedule</button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{--  this form returned when edit course  --}}
                        @if (isset($resource['action']) && $resource['action'] == 'Edit')

                            <div class="card mt-4">
                                <div class="card-body">
                                    <div class="widget-content widget-content-area br-8">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th scope="col" width="5%"> #</th>
                                                    <th class="text-center">Day</th>
                                                    <th class="text-center">Date</th>
                                                    <th class="text-center">Time <span class="badge bg-primary">student
                                                            timezone</span></th>
                                                    <th class="text-center">Duration</th>
                                                    <th class="text-center">Status</th>
                                                    {{-- <th class="text-center">Type</th> --}}
                                                    {{-- <th class="text-center">Additional course</th> --}}
                                                    {{-- <th class="text-center">Settings</th> --}}
                                                </tr>
                                                <tr aria-hidden="true" class="mt-3 d-block table-row-hidden"></tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($memberCourse->member_course_details as $details_item)
                                                    <tr>
                                                        <td>{{ $counter++ }}</td>
                                                        <td class="text-center">{{ day_name($details_item->day) }}</td>
                                                        <td class="text-center">
                                                            {{ $details_item->student_date }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ date('h:i A', strtotime($details_item->student_time)) }}
                                                        </td>
                                                        <td class="text-center">{{ $details_item->duration }} min</td>
                                                        <td class="text-center">{!! getStatusBadge($details_item->status) !!}</td>
                                                        {{-- <td class="text-center">{{ $details_item->type }}</td> --}}
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif


                    </div>
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn" id="sbmtBtn"> Submit</button>

                    {!! Form::close() !!}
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
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-repeater/jquery-repeater.js') }}"></script>
    <script src="{{ asset('assets/custom/app-schedule-add.js') }}"></script>

    <script>
        $('#sbmtBtn').on('click', function(e) {
            e.preventDefault()
            let scheduleData = [];
            let formData = {};
            for (var pair of new FormData(document.getElementById('students_form'))) {
                if (pair[0] != "_method") {
                    formData[pair[0]] = pair[1];
                }
            }
            formData["parent_id"] = "{{ $parent_id }}"
            formData["mode"] = 0 // student
            formData["type"] = 0 // store
            const daysOfWeekShort = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];

            $('.day-select').each(function(index) {
                if ($(this).prop('checked')) {
                    // Get the index of the checkbox (represents the day)
                    let dayIndex = $(this).attr('name').match(/\d+/)[0];

                    // Convert dayIndex to short name
                    let dayShortName = daysOfWeekShort[dayIndex];

                    // Get the time input value corresponding to the checked checkbox
                    let time = $('input[name="schedule[' + dayIndex + '][time]"]').val();
                    let duration = $('select[name="schedule[' + dayIndex + '][duration]"]')
                        .val();

                    // Push the short name, time input value, and duration to the scheduleData array
                    scheduleData.push({
                        value: dayShortName,
                        time: time,
                        duration: duration
                    });
                }
            });

            var form = $(this).parents('form');

            $.ajax({
                url: link + "/management/check-teacher-availability",
                method: "POST",
                data: formData,
                breforeSend: function() {
                    $('#sbmtBtn').text('Checking...');
                },
                success: function(data) {
                    $('#sbmtBtn').text('Submit');
                    if (data.status === 1) {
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
                        form.submit();
                    } else if (data.status === -1) {
                        Swal.fire({
                            title: "Error",
                            html: data.msg,
                            icon: "error",
                            buttonsStyling: false,
                        })
                    } else {
                        Swal.fire({
                            html: `Are you sure you want to <strong>Add Course</strong> ?<br><br> <span class="fs-6">${data.msg}</span>`,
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
                                form.submit();
                            }
                        });
                    }
                }
            })
        });
        $(function() {
            'use strict';

            $('.students_form').on('submit', function(e) {
                $('.sbmit_btn').html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            })

            $('.select2').select2({});

            $('.basicFlatpickr').flatpickr();

            $('.timeFlatpickr').flatpickr({
                enableTime: true,
                noCalendar: true,
                minuteIncrement: 15,
                format: "H:i",
            });

            $('.timeFlatpickr').on('change', function() {
                var inputValue = $(this).val();
                var time = inputValue.split(":");
                var hours = parseInt(time[0]);
                var minutes = parseInt(time[1]);
                // Round minutes to the nearest 15-minute interval
                var roundedMinutes = Math.round(minutes / 15) * 15;
                // Adjust hours if necessary
                hours += Math.floor(roundedMinutes / 60);
                // Normalize minutes to 0, 15, 30, or 45
                minutes = roundedMinutes % 60;
                // Format the adjusted time
                var adjustedTime = hours.toString().padStart(2, '0') + ":" + minutes.toString().padStart(2,
                    '0');
                // Set the adjusted time in the input field
                $(this).val(adjustedTime);
            })
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get radio buttons and corresponding forms
            const radioButtons = document.querySelectorAll('input[name="s_hour_rate_type"]');

            // Add event listener to each radio button
            radioButtons.forEach(function(radioButton) {
                radioButton.addEventListener('change', function() {
                    if (radioButton.value === '0') {
                        $('#s_hour_rate').val({{ $parent->hour_rate }});
                        $('#s_hour_rate').prop('disabled', true);
                    } else if (radioButton.value === '1') {
                        $('#s_hour_rate').prop('disabled', false);
                    }
                });
            });

            const teacherradioButtons = document.querySelectorAll('input[name="t_hour_rate_type"]');

            // Add event listener to each radio button
            teacherradioButtons.forEach(function(radioButton) {
                radioButton.addEventListener('change', function() {
                    if (radioButton.value === '0') {
                        const teacher = document.getElementById("teacher").value;
                        $.ajax({
                            url: link + "/management/get-teacher-hour-rate",
                            method: "GET",
                            data: {
                                'teacher_id': teacher
                            },
                            success: function(data) {
                                $('#t_hour_rate').val(data.hour_rate)
                            }
                        })
                        $('#t_hour_rate').prop('disabled', true);
                    } else if (radioButton.value === '1') {
                        $('#t_hour_rate').prop('disabled', false);
                    }
                });
            });

            $('#teacher').on('change', function(e) {
                const teacher_value = document.getElementsByName('t_hour_rate_type');
                teacher_value.forEach(function(radioButton) {
                    if (radioButton.checked && radioButton.value === "0") {
                        const teacher = document.getElementById("teacher").value;
                        $.ajax({
                            url: link + "/management/get-teacher-hour-rate",
                            method: "GET",
                            data: {
                                'teacher_id': teacher
                            },
                            success: function(data) {
                                $('#t_hour_rate').val(data.hour_rate)
                            }
                        })
                    }
                });
            });

            const teacher = document.getElementById("teacher").value;
            $.ajax({
                url: link + "/management/get-teacher-hour-rate",
                method: "GET",
                data: {
                    'teacher_id': teacher
                },
                success: function(data) {
                    $('#t_hour_rate').val(data.hour_rate)
                }
            })
            $('#t_hour_rate').prop('disabled', true);
        });
    </script>

    <script type="text/javascript">
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
        var yyyy = today.getFullYear();

        // today = mm + '/' + dd + '/' + yyyy;
        today = yyyy + '-' + mm + '-' + dd;
        $(function() {
            $('.basicFlatpickr').flatpickr();

            $('.timeFlatpickr').flatpickr({
                enableTime: true,
                noCalendar: true,
                minuteIncrement: 15,
                format: "H:i",
            });

            $('.timeFlatpickr').on('change', function() {
                var inputValue = $(this).val();
                var time = inputValue.split(":");
                var hours = parseInt(time[0]);
                var minutes = parseInt(time[1]);
                // Round minutes to the nearest 15-minute interval
                var roundedMinutes = Math.round(minutes / 15) * 15;
                // Adjust hours if necessary
                hours += Math.floor(roundedMinutes / 60);
                // Normalize minutes to 0, 15, 30, or 45
                minutes = roundedMinutes % 60;
                // Format the adjusted time
                var adjustedTime = hours.toString().padStart(2, '0') + ":" + minutes.toString().padStart(2,
                    '0');
                // Set the adjusted time in the input field
                $(this).val(adjustedTime);
            })
        });
    </script>
    <script type="text/javascript">
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
        var yyyy = today.getFullYear();

        // today = mm + '/' + dd + '/' + yyyy;
        today = yyyy + '-' + mm + '-' + dd;

        document.getElementById("Date_Time").min = today;
    </script>
@endsection
