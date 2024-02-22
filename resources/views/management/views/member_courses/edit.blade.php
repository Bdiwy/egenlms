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
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
@endsection
@permission('edit-course')
@section('content')
    <div class="col-12">
        @include('management.components.header')
        <div class="card mt-4">
            <div class="card-body">
                @if(@isset($resource['new_action']) &&$resource['new_action'] == 'Create New Copy')
                    {{ Form::model($item, array('method' => 'POST', 'route' => [$resource['route'] . '.store', [$parent_id,$item->id ]], 'class' => 'students_form', 'files' => false)) }}
                @else
                    {{ Form::model($item, array('method' => 'PATCH', 'route' => [$resource['route'] . '.update', [$parent_id,$item->id ,$memberCourse->id]], 'class' => 'students_form', 'files' => false)) }}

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
    <script>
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
@endsection
