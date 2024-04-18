@php
    $headers = [
            $resource['action'] => '.index',
        ];
@endphp
@extends('management.layouts.app')
@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection
@permission('edit-course')
@section('content')
    <div class="col-12">
        @include('management.components.header')
        <div class="card mt-4">
            <div class="card-body">
                @if(isset($resource['new_action']) &&$resource['new_action'] == 'Create New Copy')
                    {{ Form::model($item, array('method' => 'POST', 'route' => [$resource['route'] . '.store', [$parent_id,$item->id ]], 'class' => 'students_form', 'files' => false, 'id' => 'students_form')) }}
                @else
                    {{ Form::model($item, array('method' => 'PATCH', 'route' => [$resource['route'] . '.update', [$parent_id,$item->id ,$memberCourse->id]], 'class' => 'students_form', 'files' => false, 'id' => 'students_form')) }}

                @endif
                <div class="box-body">
                    @include('management.views.' .$resource['view']. '.form')
                </div>
                <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>


                {!!Form::close()!!}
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
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <!-- Initialize Bootstrap tooltips -->
    <script>
        $(document).ready(function(){
            $('[data-bs-toggle="tooltip"]').tooltip();
        });
    </script>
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
                $('.sbmit_btn').html(`<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`);
            })

            $('.select2').select2({});

            $('.basicFlatpickr').flatpickr();

            $('.timeFlatpickr').flatpickr({
                enableTime: true,
                noCalendar: true,
            });

        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Get radio buttons and corresponding forms
            const radioButtons = document.querySelectorAll('input[name="s_hour_rate_type"]');

            // Add event listener to each radio button
            radioButtons.forEach(function (radioButton) {
                radioButton.addEventListener('change', function () {
                    if (radioButton.value === '0') {
                        $('#s_hour_rate').val({{$parent->hour_rate}});
                        $('#s_hour_rate').prop('disabled', true);
                    } else if (radioButton.value === '1') {
                        $('#s_hour_rate').prop('disabled', false);
                    }
                });
            });

            document.getElementById('students_form').addEventListener('submit', function (event) {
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
            teacherradioButtons.forEach(function (radioButton) {
                radioButton.addEventListener('change', function () {
                    if (radioButton.value === '0') {
                        const teacher = document.getElementById("teacher").value;
                        $.ajax({
                            url: link + "/management/get-teacher-hour-rate",
                            method: "GET",
                            data: {'teacher_id': teacher},
                            success: function (data) {
                                $('#t_hour_rate').val(data.hour_rate)
                            }
                        })
                        $('#t_hour_rate').prop('disabled', true);
                    } else if (radioButton.value === '1') {
                        $('#t_hour_rate').prop('disabled', false);
                    }
                });
            });

            $('#teacher').on('change', function (e) {
                const teacher_value = document.getElementsByName('t_hour_rate_type');
                teacher_value.forEach(function (radioButton) {
                    if (radioButton.checked && radioButton.value === "0") {
                        const teacher = document.getElementById("teacher").value;
                        $.ajax({
                            url: link + "/management/get-teacher-hour-rate",
                            method: "GET",
                            data: {'teacher_id': teacher},
                            success: function (data) {
                                $('#t_hour_rate').val(data.hour_rate)
                            }
                        })
                    }
                });
            });

            const teacher_value = document.getElementsByName('t_hour_rate_type');
            teacher_value.forEach(function (radioButton) {
                if (radioButton.checked && radioButton.value === "0") {
                    const teacher = document.getElementById("teacher").value;
                    $.ajax({
                        url: link + "/management/get-teacher-hour-rate",
                        method: "GET",
                        data: {'teacher_id': teacher},
                        success: function (data) {
                            $('#t_hour_rate').val(data.hour_rate)
                        }
                    })
                }
            });
        });
    </script>
@endsection
