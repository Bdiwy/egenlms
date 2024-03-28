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
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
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
        @foreach($teacher_schedule as $day)
            @foreach($day as $hour)
                @if(isset($hour['student_name']))
                    @php
                        $sessions_counter++;
                        if (!in_array($hour['student_name'], $students))
                            {
                                $students[] = $hour['student_name']; $student_counter++;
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
                        Teacher: <b style="font-size: medium">{{$data->first_name}}</b>
                    </div>
                </div>
                <div class="badge bg-label-dark justify-content-center ms-5"
                     style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                    <div class="ms-2 mt-3 mb-3 me-2">
                        <b style="font-size: medium">{{$sessions_counter}}</b> sessions per week
                    </div>
                </div>
                <div class="badge bg-label-dark justify-content-center ms-5"
                     style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                    <div class="ms-2 mt-3 mb-3 me-2">
                        <b style="font-size: medium">{{$student_counter}}</b> different students
                    </div>
                </div>
                <div class="badge bg-label-dark justify-content-center ms-5 me-2"
                     style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
                    <div class="ms-3 mt-3 mb-3 me-3">
                        <b style="font-size: small">Courses Statuses: </b>
                        <span class="badge ms-4 bg-success"
                              style="display: inline-block; width: 2px; height:3px;"></span>
                        <span class="me-2" style="font-size: small">Active</span>
                        <span class="badge ms-1 bg-warning"
                              style="display: inline-block; width: 2px; height:3px;"></span>
                        <span class="me-2" style="font-size: small">Active & Unpaid</span>
                        <span class="badge ms-1 bg-danger"
                              style="display: inline-block; width: 2px; height:3px;"></span>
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
                            $spans = ['Saturday' => 1, 'Sunday' => 1, 'Monday' => 1, 'Tuesday' => 1, 'Wednesday' => 1, 'Thursday' => 1, 'Friday' => 1];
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
                                        @php
                                            $start_check_hour = strtotime("00:00");
                                            if($i == 0 and !isset($teacher_schedule[$counter][$hour])) {
                                                for ($j = 89; $j <= 95; $j++) {
                                                    $hour_query = date('H:i', $start_check_hour = strtotime('-15 minutes', $start_check_hour));
                                                    if (isset($teacher_schedule[($counter+6)%7][$hour_query])) {
                                                        $hour_rowspan = $teacher_schedule[($counter+6)%7][$hour_query]['duration'] / 15;
                                                        $from_time = Carbon::parse($hour_query);
                                                        $to_time = Carbon::parse("23:45");
                                                        $diff_rowspans = ($from_time->diffInMinutes($to_time) / 15) + 1;
                                                        $left_rowspans = $hour_rowspan-$diff_rowspans;
                                                        $course_status = $teacher_schedule[($counter+6)%7][$hour_query]['course_status'];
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
                                            } else if (isset($teacher_schedule[$counter][$hour])) {
                                                    $rowspan = $teacher_schedule[$counter][$hour]['duration'] / 15;
                                                    $course_status = $teacher_schedule[$counter][$hour]['course_status'];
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
                                                            $class='dark';
                                                    }
                                            }
                                        @endphp
                                        @if(isset($teacher_schedule[$counter][$hour]))
                                            <td class="text-center"
                                                rowspan="{{ $rowspan }}"
                                            >
                                                <div class="dropdown d-block w-100 h-100">
                                                    <a class="btn btn-label-{{$class}} d-block w-100 h-100"
                                                       href="javascript:"
                                                       type="button"
                                                       @if($i + $rowspan > 96) style="border-bottom-left-radius: 0; border-bottom-right-radius: 0;"
                                                       @endif
                                                       data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{ $teacher_schedule[$counter][$hour]['student_name'] }}
                                                        <span
                                                            class="badge ms-1 bg-{{$class}}"> (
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
                                        @elseif ($left_rowspans > 0)
                                            <td class="text-center"
                                                rowspan="{{ $left_rowspans }}"
                                            >
                                                <div class="dropdown d-block w-100 h-100">
                                                    <a class="btn btn-label-{{$class}} d-block w-100 h-100"
                                                       href="javascript:"
                                                       type="button"
                                                       style="border-top-left-radius: 0; border-top-right-radius: 0;"
                                                       data-bs-toggle="dropdown" aria-expanded="false">
                                                        {{ $teacher_schedule[($counter+6)%7][$hour_query]['student_name'] }}
                                                        <span
                                                            class="badge ms-1 bg-{{$class}}"> (
                                                            {{ $teacher_schedule[($counter+6)%7][$hour_query]['duration'] }}
                                                            min)</span>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item"
                                                               href=" {{ route('management.members.show', $teacher_schedule[($counter+6)%7][$hour_query]['student_id']) }}"><i
                                                                    class="bx bx-show me-2"></i> Show
                                                                {{ $teacher_schedule[($counter+6)%7][$hour_query]['student_name'] }}
                                                                Details </a>
                                                        </li>
                                                        <li><a class="dropdown-item"
                                                               href="{{ route('management.teacher.edit.schedual', $teacher_schedule[($counter+6)%7][$hour_query]['course_id']) }}"><i
                                                                    class="bx bxs-edit me-2"></i> Edit course</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                            @php
                                                $spans[$key] += $left_rowspans - 1;
                                                $left_rowspans = 0;
                                            @endphp
                                        @else
                                            <td class="text-center">
                                            </td>
                                        @endif
                                    @else
                                        @php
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

        <div class="modal fade" id="addcouresModal" tabindex="-1" aria-labelledby="addcouresModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-xl">
                {{ Form::open([
                    'route' => ['management.teacher.store_schedual', $data->id],
                    'files' => false,
                    'class' => 'students_form',
                    'id' => 'students_form'
                ]) }}
                <div class="modal-content">
                    <div class="modal-header">
                        {{-- <h1 class="modal-title fs-5" id="addcouresModalLabel">Add new course</h1> --}}
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @include('management.views.teachers.createSchedual')
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary sbmit_btn">Save changes</button>
                    </div>
                </div>
                {!! Form::close() !!}

            </div>
        </div>
    </div>
    <button class="btn btn-label-primary"
            style="position: fixed;
            bottom: 60px;
            right: 20px;
            box-shadow: 1px 1px 25px;
            border: none;
            width: 60px;
            height: 60px;
            padding: 10px 20px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;"
            data-bs-toggle="modal" data-bs-target="#addcouresModal"><i class='bx bx-plus-medical'></i></button>
@endsection
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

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
            });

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
                        $('#t_hour_rate').val({{$data->hour_rate}});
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
                            data: {'parent_id': parent},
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
                            data: {'parent_id': parent},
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
