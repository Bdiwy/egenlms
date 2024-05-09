@php
    $headers = [
        // "$item->name"=>'',
        'create free course' => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection
@permission('add-free-course')
@section('content')
    <div class="col-12">
        @include('management.components.header')
        <div class="card mt-3">
            <div class="card-body">
                {{ Form::open(['route' => ['management.members.member_courses.store_free_course',[$item->parent_id, $item->id]], 'files' => false, 'class' => 'students_form']) }}

                <div class="row">
                    <h4 class="fw-bolder text-center"> Free Course for Student : <a
                            href="{{ route('management.members.show', $item->id) }}"> {{ $item->name }} </a>
                    </h4>

                    <div class="col-md-6">
                        <label class="fw-bolder">Total Hours</label>
                        {!! Form::number('suggested_total_hours', '0', [
                            'step' => '0.01',
                            'required',
                            'min' => '1',
                            'class' => "form-control {{ $errors->has('suggested_total_hours') ? 'is-invalid' : null }}",
                        ]) !!}

                        <label class="fw-bolder mt-3">Courses</label>
                        <select name="course_id" required
                                class="form-select {{ $errors->has('course_id') ? ' is-invalid' : null }}">
                            <option selected disabled>Choose Courses</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}</option>
                            @endforeach
                        </select>

                        <label class="fw-bolder mt-3">Teacher</label>
                        <select name="teacher_id" required
                                class="form-select {{ $errors->has('teacher_id') ? ' is-invalid' : null }}">
                            <option selected disabled>Choose teacher</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->first_name }} {{ $teacher->last_name }}
                                </option>
                            @endforeach
                        </select>

                        <label class="fw-bolder mt-3">First session date </label> <small>(Choose the nearest day from
                            the
                            schedule)</small>
                        <div class="mb-10 fv-row col-12">
                            <div class='input-group date' id='datetimepicker6'>
                                <input type='date'
                                       class="basicFlatpickr form-control {{ $errors->has('start_date') ? ' is-invalid' : null }}"
                                       required name="start_date" placeholder="Date of first session"
                                       value="{{ old('start_date') }}" class="form-control"/>
                            </div>
                        </div>

                        <div class="d-none">
                            <label class="fw-bolder mt-3" for="s_hour_rate">Student Hour Rate</label>
                            <div class="my-2">
                                <div class="d-grid gap-1 mt-2 d-flex">
                                    <div class="form-check form-check-primary me-3">
                                        <input name="s_hour_rate_type" class="form-check-input" type="radio" value="0"
                                               id="hour_rate_as_parent"
                                               @if(isset($resource['action']) && $resource['action'] == 'Edit')
                                                   @if (is_null($memberCourse->parent_hour_rate)) checked
                                               @endif
                                               @else
                                                   checked
                                            @endif
                                        />
                                        <label class="form-check-label" for="hour_rate_as_parent">As Parent
                                            Profile</label>
                                    </div>
                                    <div class="form-check form-check-primary me-3">
                                        <input name="s_hour_rate_type" class="form-check-input" type="radio" value="1"
                                               id="hour_rate_custom"
                                               @if(isset($resource['action']) && $resource['action'] == 'Edit')
                                                   @if (!is_null($memberCourse->parent_hour_rate)) checked
                                            @endif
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
                                        @if (isset($resource['action']) && $resource['action'] == 'Edit')
                                            @if (is_null($memberCourse->parent_hour_rate)) value="{{ $parent->hour_rate }}"
                                        disabled @else value="{{ $memberCourse->parent_hour_rate }}" @endif
                                        @else
                                            value="{{$parent->hour_rate}}" disabled @endif
                                    />
                                </div>
                            </div>

                            <label class="fw-bolder mt-3" for="t_hour_rate">Teacher Hour Rate</label>
                            <div class="my-2">
                                <div class="d-grid gap-1 mt-2 d-flex">
                                    <div class="form-check form-check-primary me-3">
                                        <input name="t_hour_rate_type" class="form-check-input" type="radio" value="0"
                                               id="hour_rate_as_teacher"
                                               @if(isset($resource['action']) && $resource['action'] == 'Edit')
                                                   @if (is_null($memberCourse->teacher_hour_rate)) checked
                                               @endif
                                               @else
                                                   checked
                                            @endif
                                        />
                                        <label class="form-check-label" for="hour_rate_as_teacher">As Teacher
                                            Profile</label>
                                    </div>
                                    <div class="form-check form-check-primary me-3">
                                        <input name="t_hour_rate_type" class="form-check-input" type="radio" value="1"
                                               id="t_hour_rate_custom"
                                               @if(isset($resource['action']) && $resource['action'] == 'Edit')
                                                   @if (!is_null($memberCourse->teacher_hour_rate)) checked
                                            @endif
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
                                        @if (isset($resource['action']) && $resource['action'] == 'Edit')
                                            @if (is_null($memberCourse->teacher_hour_rate)) disabled
                                        @else value="{{ $memberCourse->teacher_hour_rate }}" @endif
                                        @else
                                            value="0" disabled
                                        @endif
                                    />
                                </div>
                            </div>
                        </div>


                    </div>

                    <div class="col-md-6">
                        <label class="fw-bolder">Select Schedule</label> <span class="mb-1 me-1 badge bg-primary">Student
                            timezone</span>

                        @for ($i = 0; $i < 7; $i++)
                            <div class="input-group mb-4">
                                <div class="input-group-text">
                                    <input class="form-check-input" type="checkbox"
                                           name="schedule[{{ $i }}][value]" value="{{ day_name($i, 'short') }}"
                                           id="flexCheckDefault{{ $i }}"
                                           aria-label="Checkbox for following text input">
                                    <label for="flexCheckDefault{{ $i }}" class="mt-1 ms-2">
                                        {{ day_name($i) }} </label>
                                </div>
                                <input type="time" class="timeFlatpickr form-control"
                                       name="schedule[{{ $i }}][time]"
                                       value="{{ old('schedule[' . $i . '][time]') ? old('schedule[' . $i . '][time]') : date('H:00', time()) }}">

                                <select name="schedule[{{ $i }}][duration]" required class="form-control">
                                    <option value="15"> 15</option>
                                    <option value="30" selected> 30</option>
                                    <option value="45"> 45</option>
                                    <option value="60"> 60</option>
                                </select>

                            </div>
                        @endfor
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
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
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

    <script>
        @if(!is_null($conflict))
        $('.sbmit_btn').on('click', function (e) {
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

                    form.submit();
                }
            });

        });
        @endif
        $(function () {
            'use strict';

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

            $('.timeFlatpickr').on('change', function () {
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
                var adjustedTime = hours.toString().padStart(2, '0') + ":" + minutes.toString().padStart(2, '0');
                // Set the adjusted time in the input field
                $(this).val(adjustedTime);
            })
        });
    </script>
@endsection
