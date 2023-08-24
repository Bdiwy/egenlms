@php
    use Carbon\Carbon;
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/fullcalendar/fullcalendar.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/css/pages/app-calendar.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
    <style>
        td,th{
            padding: 0!important;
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

        <div class="card">
            <div class="card-bady ">
                <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>

                            @for ($i = 0; $i < 7; $i++)
                                <th class="py-1 px-1">{{ day_name($i) }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        @php
                         $startTime = strtotime('23:45');
                        @endphp
                            @for ($i=0;$i<96;$i++)
                                @php
                                    $hour = date('H:i', $startTime = strtotime("+15 minutes", $startTime));
                                @endphp
                                <tr>

                                    <td class="text-nowrap py-1 px-1"> {{date('h:i A',strtotime($hour))}}</td>
                                    <td>{!! isset($teacher_schedule['0'][$hour])?$teacher_schedule['0'][$hour]:null !!}</td>
                                    <td>{!! isset($teacher_schedule['1'][$hour])?$teacher_schedule['1'][$hour]:null !!}</td>
                                    <td>{!! isset($teacher_schedule['2'][$hour])?$teacher_schedule['2'][$hour]:null !!}</td>
                                    <td>{!! isset($teacher_schedule['3'][$hour])?$teacher_schedule['3'][$hour]:null !!}</td>
                                    <td>{!! isset($teacher_schedule['4'][$hour])?$teacher_schedule['4'][$hour]:null !!}</td>
                                    <td>{!! isset($teacher_schedule['5'][$hour])?$teacher_schedule['5'][$hour]:null !!}</td>
                                    <td>{!! isset($teacher_schedule['6'][$hour])?$teacher_schedule['6'][$hour]:null !!}</td>


                                    {{-- <td>{{getTeacherCalender($data->id, $hour,0)}}</td>
                                    <td>{{getTeacherCalender($data->id, $hour,1)}}</td>
                                    <td>{{getTeacherCalender($data->id, $hour,2)}}</td>
                                    <td>{{getTeacherCalender($data->id, $hour,3)}}</td>
                                    <td>{{getTeacherCalender($data->id, $hour,4)}}</td>
                                    <td>{{getTeacherCalender($data->id, $hour,5)}}</td>
                                    <td>{{getTeacherCalender($data->id, $hour,6)}}</td> --}}


                                </tr>
                            @endfor
                    </tbody>
                </table>
            </div>
            </div>
        </div>

    </div>
@endsection
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/fullcalendar/fullcalendar.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/moment/moment.js') }}"></script>
    <script src="{{ asset('storage/assets/js/app-calendar.js') }}"></script>
    <script src="{{ asset('storage/assets/js/app-calendar-events.js') }}"></script>


    <script>
        // const button = document.getElementById('kt_docs_sweetalert_html');
        $('.deleteStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Delete</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Delete!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });



        $('.activateStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Activate</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Activate!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });


        $('.deactivateStud').on('click', function(e) {
            e.preventDefault();
            var form = $(this).parents('form');
            Swal.fire({
                html: `Are you sure you want to <strong>Deactive</strong> ?`,
                icon: "question",
                buttonsStyling: false,
                showCancelButton: true,
                confirmButtonText: "Yes, Deactive!",
                cancelButtonText: 'Nope, cancel it',
                customClass: {
                    confirmButton: "btn btn-primary",
                    cancelButton: "btn btn-danger"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });


    </script>
@endsection
