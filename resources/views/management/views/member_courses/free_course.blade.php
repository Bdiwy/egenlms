@php
    $headers = [
        // "$item->name"=>'',
        'create free course' => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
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

                        <label class="fw-bolder mt-3">First session date </label> <small>(Choose the nearest day from the
                            schedule)</small>
                        <div class="mb-10 fv-row col-12">
                            <div class='input-group date' id='datetimepicker6'>
                                <input type='date'
                                    class="basicFlatpickr form-control {{ $errors->has('start_date') ? ' is-invalid' : null }}"
                                    required name="start_date" placeholder="Date of first session"
                                    value="{{ old('start_date') }}" class="form-control" />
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
                                    <option value="15"> 15 </option>
                                    <option value="30" selected> 30 </option>
                                    <option value="45"> 45 </option>
                                    <option value="60"> 60 </option>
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
        $(function() {
            'use strict';

            $('.students_form').on('submit', function(e) {
                $('.sbmit_btn').html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            })

            $('.basicFlatpickr').flatpickr({
                minDate: 'today',
            });

            $('.timeFlatpickr').flatpickr({
                enableTime: true,
                noCalendar: true,
            });
        });
    </script>
@endsection
