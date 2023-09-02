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
@endsection
@section('content')
    <div class="layout-px-spacing">
        <div class="middle-content container-xxl p-0">
            @include('management.components.header')
            <div class="card mt-4">
                <div class="card-body">
                    {{ Form::model($item, ['method' => 'PATCH', 'route' => ['management.members.member_courses.updateActivatecourse', $parent_id, $item->id, $memberCourse->id], 'class' => 'students_form', 'files' => false]) }}
                    <div class="box-body">


                        <div class="row">
                            <h4 class="fw-bolder text-center"> Schedule for Student : {{ $item->name }}
                                {{ $parent->first_name }}</h4>
                            <h5 class="text-center">Available Hours Count <span class="badge bg-primary">
                                    {{ $available_hours_count }}</span></h5>
                            <div class="col-md-6">
                                @php
                                    if (isset($resource['action']) && $resource['action'] == 'Edit') {
                                        $hours_average = $memberCourse->total_hours;
                                        $available_hours_count += $memberCourse->total_hours;
                                    }
                                @endphp
                                <label class="fw-bolder">Total Hours</label>
                                {!! Form::number('suggested_total_hours', $available_hours_count, [
                                    'id' => 'age',
                                    'step' => '0.01',
                                    'required',
                                    'min' => '0',
                                    'max' => $available_hours_count,
                                    'class' => "form-control {{ $errors->has('suggested_total_hours') ? 'is-invalid' : null }}",
                                ]) !!}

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
                                <select name="teacher_id" required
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
                                <label class="fw-bolder">Select Schedule</label>

                                {{-- {{ getDayNameChecked("$i",json_decode($memberCourse->schedule, true)) }} --}}
                                {{-- @php var_dump(getDayNameChecked("$i",json_decode($memberCourse->schedule, true))) @endphp --}}
                                @php
                                    if (isset($resource['action']) && $resource['action'] == 'Edit') {
                                        $data_schedule = json_decode($memberCourse->schedule, true);
                                        $edit = true;
                                    } else {
                                        $edit = false;
                                        $data_schedule = [];
                                    }
                                @endphp

                                @for ($i = 0; $i < 7; $i++)
                                    <div class="input-group mb-4">
                                        <div class="input-group-text">
                                            <input class="form-check-input" type="checkbox"
                                                name="schedule[{{ $i }}][value]"
                                                {{ getDayNameChecked("$i", $data_schedule) }}
                                                value="{{ day_name($i, 'short') }}"
                                                id="flexCheckDefault{{ $i }}"
                                                aria-label="Checkbox for following text input">
                                            <label for="flexCheckDefault{{ $i }}" class="mt-1 ms-2">
                                                {{ day_name($i) }} </label>
                                        </div>
                                        <input type="time" class="timeFlatpickr form-control"
                                            name="schedule[{{ $i }}][time]"
                                            @if ($edit) value="{{ getTimeChecked($i, $data_schedule) }}"
                    @else 
                    value="{{ old('schedule[' . $i . '][time]') ? old('schedule[' . $i . '][time]') : date('h:i', time()) }}" @endif>

                                        <select name="schedule[{{ $i }}][duration]" required
                                            class="form-control">
                                            <option @if (getDurationChecked($i, $data_schedule) == '15' or old('schedule[{{ $i }}][duration]') == '15') selected @endif value="15"> 15
                                            </option>
                                            <option @if (getDurationChecked($i, $data_schedule) == '30' or old('schedule[{{ $i }}][duration]') == '30') selected @endif value="30"> 30
                                            </option>
                                            <option @if (getDurationChecked($i, $data_schedule) == '45' or old('schedule[{{ $i }}][duration]') == '45') selected @endif value="45"> 45
                                            </option>
                                            <option @if (getDurationChecked($i, $data_schedule) == '60' or old('schedule[{{ $i }}][duration]') == '60') selected @endif value="60"> 60
                                            </option>
                                        </select>

                                    </div>
                                @endfor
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
                                                    <th scope="col" width="5%"> # </th>
                                                    <th class="text-center">Day</th>
                                                    <th class="text-center">Date </th>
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
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>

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
