@php
    $headers = [
        $resource['action'] => '.index',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('edit-course')
    @section('content')
        <div class="col-12">
            @include('management.components.header')
            <div class="card mt-4">
                <div class="card-body">
                    @if (isset($resource['new_action']) && $resource['new_action'] == 'Create New Copy' or
                            isset($resource['action']) && $resource['action'] == 'Approve Schedule Request')
                        {{ Form::model($item, ['method' => 'POST', 'route' => [$resource['route'] . '.store', [$parent_id, $item->id]], 'class' => 'students_form', 'files' => false, 'id' => 'students_form']) }}
                    @else
                        {{ Form::model($item, ['method' => 'PATCH', 'route' => [$resource['route'] . '.update', [$parent_id, $item->id, $memberCourse->id]], 'class' => 'students_form', 'files' => false, 'id' => 'students_form']) }}
                    @endif
                    <div class="box-body">
                        @include('management.views.' . $resource['view'] . '.form')
                    </div>
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn" id="sbmtBtn"> Submit</button>

                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    @endsection
@endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-repeater/jquery-repeater.js') }}"></script>
    <script src="{{ asset('assets/custom/app-schedule-add.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <!-- Initialize Bootstrap tooltips -->
    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });
    </script>
    <script>
        @if (!is_null($conflict))
            $('.sbmit_btn').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form');
                Swal.fire({
                    html: `This course has a conflict, Are you sure you want to <strong>Update</strong> ?`,
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes, Update!",
                    cancelButtonText: 'Nope, cancel it',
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

            });
        @endif

        $('#sbmtBtn').on('click', function(e) {
            e.preventDefault()
            let scheduleData = [];
            let formData = {};
            for (var pair of new FormData(document.getElementById('students_form'))) {
                if (pair[0] !== '_method') {
                    formData[pair[0]] = pair[1];
                }
            }
            formData["parent_id"] = "{{ $parent_id }}"
            formData["mode"] = 0 // student
            @if (isset($resource['action']) && $resource['action'] == 'Approve Schedule Request' or
                    isset($resource['new_action']) && $resource['new_action'] == 'Create New Copy')
                formData["type"] = 0 // store
            @else
                formData["type"] = 1 // update
                formData["member_course_id"] = "{{ $memberCourse->id }}" // member_course_id
            @endif
            const daysOfWeekShort = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];

            $('.day-select').each(function(index) {
                if ($(this).prop('checked')) {
                    // Get the index of the checkbox (represents the day)
                    let dayIndex = $(this).attr('name').match(/\d+/)[0];

                    // Convert dayIndex to short name
                    let dayShortName = daysOfWeekShort[dayIndex];

                    // Get the time input value corresponding to the checked checkbox
                    let time = $('input[name="schedule[' + dayIndex + '][time]"]').val();
                    let duration = $('select[name="schedule[' + dayIndex + '][duration]"]').val();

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
        })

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

            document.getElementById('students_form').addEventListener('submit', function(event) {
                // Create a hidden input field and set its value to the disabled input field's value
                console.log($('#s_hour_rate').val())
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
    </script>
@endsection
