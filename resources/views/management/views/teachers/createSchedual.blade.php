@php
    use Carbon\Carbon;
    $headers = [
        $resource['action'] => '.index',
    ];
    $counter = 1;
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
@endsection
@section('content')
    <div class="col-12">
        @include('management.components.header')
        <div class="card mt-4">
            <div class="card-body">
                {{ Form::open([
                    'route' => ['management.teacher.store_schedual', $data->id],
                    'files' => false,
                    'class' => 'students_form',
                    'id' => 'students_form',
                ]) }}
                <div class="row">
                    <h4 class="fw-bolder text-center"> Add new Course </h4>

                    <div class="available_hours_count">
                    </div>

                    <div class="col-md-6">

                        <label class="fw-bolder">Select Parent</label>
                        <select name="parent_id" data-token="{{ csrf_token() }}" id="parent_id"
                                class="form-control select2 {{ $errors->has('parent_id') ? 'is-invalid' : null }}">
                            <option disabled selected> Select Parent</option>
                            @php
                                $parents = App\Models\Student::where('status','Active')->select('id', 'first_name', 'last_name')->get();
                            @endphp
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->first_name . ' ' . $parent->last_name }}
                                </option>
                            @endforeach
                        </select>

                        <label class="fw-bolder mt-3">Select Child</label>
                        <select name="student_id" id="student_id"
                                class="form-control select2 {{ $errors->has('student_id') ? 'is-invalid' : null }}">
                            <option disabled selected> Select child</option>

                        </select>

                        <div class="d-none" id="Hours_Coures">
                            <label class="fw-bolder mt-3 ">Total Hours</label>
                            {!! Form::number('suggested_total_hours', '0', [
                                'step' => '0.01',
                                'id' => 'available_hours_count',
                                'min' => '0',
                                // 'max' => '1',
                                'class' => 'form-control' . ($errors->has('suggested_total_hours') ? 'is-invalid' : null),
                            ]) !!}
                        </div>

                        <label class="fw-bolder mt-3">Courses</label>
                        <select name="course_id" required
                                class="form-select select2 {{ $errors->has('course_id') ? ' is-invalid' : null }}">
                            <option selected disabled>Choose Courses</option>
                            @php
                                $courses = App\Models\Course::select('id', 'name')->get();
                            @endphp
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>


                        <label class="fw-bolder mt-3">First session date </label> <small>(Choose the nearest day from
                            the
                            schedule)</small>
                        <div class="mb-10 fv-row col-12">
                            <div class='input-group date' id='datetimepicker6'>
                                <input type='date'
                                       class="basicFlatpickr form-control {{ $errors->has('start_date') ? ' is-invalid' : null }}"
                                       required name="start_date" placeholder="Date Time"/>
                            </div>
                        </div>
                        <div>
                            <label class="fw-bolder mt-3" for="s_hour_rate">Student Hour Rate</label>
                            <div class="my-2">
                                <div class="d-grid gap-1 mt-2 d-flex">
                                    <div class="form-check form-check-primary me-3">
                                        <input name="s_hour_rate_type" class="form-check-input" type="radio"
                                               value="0" id="hour_rate_as_parent" checked/>
                                        <label class="form-check-label" for="hour_rate_as_parent">As Parent
                                            Profile</label>
                                    </div>
                                    <div class="form-check form-check-primary me-3">
                                        <input name="s_hour_rate_type" class="form-check-input" type="radio"
                                               value="1" id="hour_rate_custom"/>
                                        <label class="form-check-label" for="hour_rate_custom">Custom</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-10 fv-row col-12">
                                <div class='input-group'>
                                    <input
                                        class="form-control {{ $errors->has('student_hour_rate') ? ' is-invalid' : null }}"
                                        id="s_hour_rate" type="number" required name="student_hour_rate" step=".001"
                                        value="0" disabled/>
                                </div>
                            </div>

                            <label class="fw-bolder mt-3" for="t_hour_rate">Teacher Hour Rate</label>
                            <div class="my-2">
                                <div class="d-grid gap-1 mt-2 d-flex">
                                    <div class="form-check form-check-primary me-3">
                                        <input name="t_hour_rate_type" class="form-check-input" type="radio"
                                               value="0" id="hour_rate_as_teacher" checked/>
                                        <label class="form-check-label" for="hour_rate_as_teacher">As Teacher
                                            Profile</label>
                                    </div>
                                    <div class="form-check form-check-primary me-3">
                                        <input name="t_hour_rate_type" class="form-check-input" type="radio"
                                               value="1" id="t_hour_rate_custom"/>
                                        <label class="form-check-label" for="t_hour_rate_custom">Custom</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-10 fv-row col-12">
                                <div class='input-group'>
                                    <input
                                        class="form-control {{ $errors->has('student_hour_rate') ? ' is-invalid' : null }}"
                                        id="t_hour_rate" type="number" required name="teacher_hour_rate" step=".001"
                                        value="{{ $data->hour_rate }}" disabled/>
                                </div>
                            </div>
                        </div>
                        <label class="fw-bolder mt-3">Count Cancel Available</label>
                        <select name="count" class="form-select">
                            <option @if(isset($memberCourse->count) && $memberCourse->count == '-1') selected @endif value="-1">Off</option>
                            @for($i = 0; $i <= 10; $i++)
                                <option @if(isset($memberCourse->count) && $memberCourse->count == $i) selected @endif value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                        <div class="input-group mt-3">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" name="createInvoice" value="1"
                                       id="flexCreateInvoice">
                                <label class="form-check-label mt-1 ms-2" for="flexCreateInvoice">
                                    Create Invoice
                                </label>
                            </div>
                        </div>
                        <small>(use it when separated invoice)</small>
                    </div>

                    <div class="col-md-6">
                        <label class="fw-bolder">Select Schedule</label>
                        <span class="badge bg-warning ms-1 mb-1">Teacher Timezone</span>
                        <div class="source-item">
                            <div data-repeater-list="schedule">
                                <div data-repeater-item class="input-group mb-4 repeater-wrapper">
                                    <select class="form-control" name="value">
                                        @for ($i = 0; $i < 7; $i++)
                                            <option value="{{ day_name($i, 'short') }}">{{ day_name($i) }}</option>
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
                                    <button type="button" data-repeater-delete class="btn btn-danger">Remove</button>
                                </div>
                            </div>
                            <button type="button" data-repeater-create class="btn btn-primary">Add Schedule</button>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4 sbmit_btn" id="sbmtBtn"> Submit</button>

                {!! Form::close() !!}
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-repeater/jquery-repeater.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/custom/app-schedule-add.js') }}"></script>
    <script>
        $(function () {
            $('.students_form').on('submit', function (e) {
                $('.sbmit_btn').html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            })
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

            $('.select2').select2({});

            $('#sbmtBtn').on('click', function (e) {
                e.preventDefault()
                let scheduleData = [];
                let formData = {};
                for (var pair of new FormData(document.getElementById('students_form'))) {
                    formData[pair[0]] = pair[1];
                }
                formData["teacher_id"] = "{{ $data->id }}"
                formData["mode"] = 1 // teacher
                formData["type"] = 0 // store
                const daysOfWeekShort = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];

                $('.day-select').each(function (index) {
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
                    breforeSend: function () {
                        $('#sbmtBtn').text('Checking...');
                    },
                    success: function (data) {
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
            })

            $('#parent_id').on('change', function (e) {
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

                    beforeSend: function () {
                        $('#backData').html('<div class="loader"></div>');
                    },
                    success: function (data) {
                        if (data.status == '1') {
                            $('#available_hours_count').val(data.msg.available_hours_count);
                            //     // $('#available_hours_count').attr('max', data.msg.available_hours_count);
                            $('.available_hours_count').html(data.msg.available_hours_count);
                            $('#student_id').html(data.msg.children);
                            //     console.log(data.msg.hours);
                            if (data.msg.hours) {
                                $('#Hours_Coures').removeClass('d-none');
                            } else {
                                $('#Hours_Coures').addClass('d-none');
                                $('#suggested_total_hours').val(0);
                            }
                        }
                    },

                })
            });
            // const button = document.getElementById('kt_docs_sweetalert_html');

        });

        document.addEventListener("DOMContentLoaded", function () {
            // Get radio buttons and corresponding forms
            const radioButtons = document.querySelectorAll('input[name="t_hour_rate_type"]');

            // Add event listener to each radio button
            radioButtons.forEach(function (radioButton) {
                radioButton.addEventListener('change', function () {
                    if (radioButton.value === '0') {
                        $('#t_hour_rate').val({{ $data->hour_rate }});
                        $('#t_hour_rate').prop('disabled', true);
                    } else if (radioButton.value === '1') {
                        $('#t_hour_rate').prop('disabled', false);
                    }
                });
            });

            document.getElementById('students_form').addEventListener('submit', function (event) {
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
            teacherradioButtons.forEach(function (radioButton) {
                radioButton.addEventListener('change', function () {
                    if (radioButton.value === '0') {
                        const parent = document.getElementById("parent_id").value;
                        $.ajax({
                            url: link + "/management/get-parent-hour-rate",
                            method: "GET",
                            data: {
                                'parent_id': parent
                            },
                            success: function (data) {
                                $('#s_hour_rate').val(data.hour_rate)
                            }
                        })
                        $('#s_hour_rate').prop('disabled', true);
                    } else if (radioButton.value === '1') {
                        $('#s_hour_rate').prop('disabled', false);
                    }
                });
            });

            $('#parent_id').on('change', function (e) {
                const parent_value = document.getElementsByName('s_hour_rate_type');
                parent_value.forEach(function (radioButton) {
                    if (radioButton.checked && radioButton.value === "0") {
                        const parent = document.getElementById("parent_id").value;
                        $.ajax({
                            url: link + "/management/get-parent-hour-rate",
                            method: "GET",
                            data: {
                                'parent_id': parent
                            },
                            success: function (data) {
                                $('#s_hour_rate').val(data.hour_rate)
                            }
                        })
                    }
                });
            });
        });
    </script>
@endsection
