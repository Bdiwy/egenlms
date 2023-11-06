@php
    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('title', $resource['title'])

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <style>
        .form-control[readonly] {
            background: #fff;
        }
    </style>
@endsection
@permission('add-child')
@section('content')
    <div class="layout-px-spacing">
        <div class="middle-content container-xxl p-0">
            @include('management.components.header')
            <div class=" card mt-4">
                <div class="card-body">
                    {{ Form::open(['route' => [$resource['route'] . '.store', $parent_id], 'files' => false, 'class' => 'students_form']) }}
                    <div class="box-body">

                        @include('management.views.' . $resource['view'] . '.form')

                        <div class="row mt-3">
                            <div class="col-12">

                                <input type="checkbox" class="form-check-input chkBestSeller" @if(old('hasTrial')) checked @endif name="hasTrial"
                                    id="exampleCheck1">
                                <label class="form-check-label addTrial" style="margin-top: 2px" for="exampleCheck1">Add
                                    trial</label>

                                <div class="row" style="display: none">
                                    <div class="col-md-6">
                                        <label class="fw-bolder mt-3">Active course</label>
                                        <select name="active_course"
                                            class="form-select {{ $errors->has('active_course') ? ' is-invalid' : null }}">
                                            <option selected disabled>Choose course</option>
                                            @foreach ($courses as $course)
                                                <option @if (isset($item) && $item->active_course_id == $course->id) selected @endif
                                                    value="{{ $course->id }}">{{ $course->name }}</option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="fw-bolder mt-3">Teacher</label>
                                        <select name="teacher_id" class="form-select {{ $errors->has('teacher_id') ? ' is-invalid' : null }}">
                                            <option selected disabled>Choose teacher</option>
                                            @foreach ($teachers as $teacher)
                                                <option value="{{ $teacher->id }}">{{ $teacher->first_name }}
                                                    {{ $teacher->last_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">

                                        <label class="fw-bolder mt-3">Duration (min)</label>
                                        <select name="duration" class="form-select {{ $errors->has('duration') ? ' is-invalid' : null }}">
                                            <option value="15">15</option>
                                            <option value="30" selected>30</option>
                                            <option value="45">45</option>
                                            <option value="60">60</option>

                                        </select>


                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bolder mt-3">Trial statement </label><small> (According to teacher)</small>
                                        <select name="accounting_statement" class="form-select {{ $errors->has('accounting_statement') ? ' is-invalid' : null }}">
                                            <option value="1">Paid</option>
                                            <option value="2" selected>Paid if continue</option>
                                            <option value="3">Free</option>

                                        </select>

                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bolder mt-3">Date </label><small> (Student date)</small>
                                        <input class="form-control basicFlatpickr {{ $errors->has('date') ? ' is-invalid' : null }}" name="date" type="date"
                                            value="{{ (old("date"))?old("date"):date('Y-m-d', time())}}" id="">

                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bolder mt-3">Time </label><small> (Student time)</small>
                                        <input class="form-control timeFlatpickr {{ $errors->has('time') ? ' is-invalid' : null }}" type="time" name="time"
                                            value="{{ (old("time"))?old("time"):date('h:i', time())}}">

                                    </div>



                                </div>
                            </div>
                        </div>



                    </div>
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
@endpermission
@section('scripts')
    {{-- <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> --}}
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
            });

            $('.basicFlatpickr').flatpickr({
                minDate: 'today',
            });

            $('.timeFlatpickr').flatpickr({
                enableTime: true,
                noCalendar: true,

            });
            // if ($('.chkBestSeller').hasAttr('checked')) {
            if (typeof $('.chkBestSeller').attr('checked') !== 'undefined') {
                $('.addTrial').next().toggle();
            }
            $('.chkBestSeller').on('change', function() {
                $('.addTrial').next().toggle();
            });


        });
    </script>
@endsection
