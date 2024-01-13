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

        <div class="card">
            <div class="card-bady ">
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
                            @endphp
                            @for ($i = 0; $i < 96; $i++)
                                @php
                                    $hour = date('H:i', $startTime = strtotime('+15 minutes', $startTime));
                                    $free = '';
                                @endphp
                                <tr>

                                    <td class="text-nowrap text-center py-1 px-1"> {{ date('h:i A', strtotime($hour)) }}
                                    </td>
                                    <td class="py-1 text-center">{!! isset($teacher_schedule['0'][$hour]) ? $teacher_schedule['0'][$hour] : $free !!}</td>
                                    <td class="py-1 text-center">{!! isset($teacher_schedule['1'][$hour]) ? $teacher_schedule['1'][$hour] : $free !!}</td>
                                    <td class="py-1 text-center">{!! isset($teacher_schedule['2'][$hour]) ? $teacher_schedule['2'][$hour] : $free !!}</td>
                                    <td class="py-1 text-center">{!! isset($teacher_schedule['3'][$hour]) ? $teacher_schedule['3'][$hour] : $free !!}</td>
                                    <td class="py-1 text-center">{!! isset($teacher_schedule['4'][$hour]) ? $teacher_schedule['4'][$hour] : $free !!}</td>
                                    <td class="py-1 text-center">{!! isset($teacher_schedule['5'][$hour]) ? $teacher_schedule['5'][$hour] : $free !!}</td>
                                    <td class="py-1 text-center">{!! isset($teacher_schedule['6'][$hour]) ? $teacher_schedule['6'][$hour] : $free !!}</td>

                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="modal fade" id="addcouresModal" tabindex="-1" aria-labelledby="addcouresModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                {{ Form::open([
                    'route' => ['management.teacher.store_schedual', $data->id],
                    'files' => false,
                    'class' => 'students_form',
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
                            // $('#available_hours_count').attr('max', data.msg.available_hours_count);
                            $('.available_hours_count').html(data.msg.available_hours_count);
                            $('#student_id').html(data.msg.children);

                        }
                    },

                })
            });
            // const button = document.getElementById('kt_docs_sweetalert_html');


            /*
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

            });*/
        });
    </script>
@endsection
