@php
    use App\Models\Admin;

@endphp
@extends('management.layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet"
          href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}"/>
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endsection

@section('content')
    <div class="layout-px-spacing">
        <div class="middle-content container-xxl p-0">
            <div class="card mt-4">
                <div class="card-body">
                    {{ Form::model($item, ['method' => 'PATCH', 'route' => [$resource['route'] . '.update', $parent_id, $item->id], 'class' => 'form-horizontal', 'files' => true, 'id'=>'students_form']) }}

                    @include('management.views.' . $resource['view'] . '.form')
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn" id="sbmtBtn"> Submit</button>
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
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>
    <script>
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

            });
            $('.select2').select2({});

            $('#sbmtBtn').on('click', function (event) {
                event.preventDefault()
                let formData = {};
                for (var pair of new FormData(document.getElementById('students_form'))) {
                    if (pair[0] !== '_method') {
                        formData[pair[0]] = pair[1];
                    }
                }
                formData["type"] = 1 // edit
                formData["session_id"] = "{{$item->id}}" // edit

                var form = $(this).parents('form');

                $.ajax({
                    url: link + "/management/check-trial-availability",
                    method: "POST",
                    data: formData,
                    breforeSend: function () {
                    },
                    success: function (data) {
                        if (data.status === 1) {
                            form.submit();
                        } else if (data.status === -1) {
                            Swal.fire({
                                title: "Error",
                                html: `Something went wrong. ` + data.msg,
                                icon: "error",
                                buttonsStyling: false,
                            })
                        } else {
                            Swal.fire({
                                html: `Are you sure you want to <strong>Add Trial</strong> ?<br><br> <span class="fs-6">${data.msg}</span>`,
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
                                    form.submit();
                                }
                            });
                        }
                    }
                })
            })
        });
    </script>
@endsection
