@php
    use Carbon\Carbon;
    // $headers = [
    //     $resource['header'] => $resource['route'],
    //     $resource['action'] => '#',
    // ];
@endphp
@extends('teacher.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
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

    {{-- <div class="col-12 mb-4">
        @include('teacher.components.header')
    </div> --}}

    {{-- <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">

        @include('management.views.teachers.teacher_header')

    </div> --}}
    {{-- <div class="col-xl-8 col-lg-7 col-md-12 order-0 order-md-1"> --}}
    <div class="col-12">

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
                                    $empty_row = true;
                                    $empty_counter = 0;

                                    foreach ($spans as $span => $value) {
                                        if ($value != 1 or isset($teacher_schedule[$empty_counter][$hour])) {
                                            $empty_row = false;
                                        }
                                        $empty_counter++;
                                    }
                                @endphp

                                @if (!$empty_row)
                                    <tr>
                                        <td class="text-nowrap text-center py-1 px-1">
                                            {{ date('h:i A', strtotime($hour)) }}
                                        </td>
                                        @foreach ($spans as $key => $value)
                                            @if ($value == 1)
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
                                                    } else {
                                                        if (isset($teacher_schedule[$counter][$hour])) {
                                                            $rowspan =
                                                                $teacher_schedule[$counter][$hour]['duration'] / 15;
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
                                                            }
                                                        }
                                                    }
                                                @endphp

                                                @if (isset($teacher_schedule[$counter][$hour]))
                                                    <td class="text-center" rowspan="{{ $rowspan }}">
                                                        <div class="d-block w-100 h-100">
                                                            <a class="btn btn-label-{{ $class }} d-block w-100 h-100"
                                                                href="javascript:" type="button"
                                                                @if ($i + $rowspan > 95) style="border-bottom-left-radius: 0; border-bottom-right-radius: 0;" @endif
                                                                aria-expanded="false">
                                                                {{ $teacher_schedule[$counter][$hour]['student_name'] }}
                                                                <span class="badge ms-1 bg-{{ $class }}"> (
                                                                    {{ $teacher_schedule[$counter][$hour]['duration'] }}
                                                                    min)</span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                @elseif ($left_rowspans > 0)
                                                    <td class="text-center" rowspan="{{ $left_rowspans }}">
                                                        <div class="d-block w-100 h-100">
                                                            <a class="btn btn-label-{{ $class }} d-block w-100 h-100"
                                                                href="javascript:" type="button"
                                                                style="border-top-left-radius: 0; border-top-right-radius: 0;"
                                                                aria-expanded="false">
                                                                {{ $teacher_schedule[($counter + 6) % 7][$hour_query]['student_name'] }}
                                                                <span class="badge ms-1 bg-{{ $class }}"> (
                                                                    {{ $teacher_schedule[($counter + 6) % 7][$hour_query]['duration'] }}
                                                                    min)</span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                @else
                                                    <td class="text-center">
                                                    </td>
                                                @endif

                                                @if (isset($teacher_schedule[$counter][$hour]))
                                                    @php
                                                        $spans[$key] += $rowspan - 1;
                                                    @endphp
                                                @elseif($left_rowspans > 0)
                                                    @php
                                                        $spans[$key] += $left_rowspans - 1;
                                                    @endphp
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
                                @endif
                            @endfor
                        </tbody>
                    </table>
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
    </script>
@endsection
