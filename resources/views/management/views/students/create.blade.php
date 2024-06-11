@php

    $headers = [
        $resource['header'] => $resource['route'] . '.index',
        $resource['action'] => '#',
    ];
@endphp
@extends('management.layouts.app')
@section('title', $resource['title'] . ' | ' . $resource['action'])

@section('styles')
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />

    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
    <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/tagify/tagify.css')}}">

    <style>
        .flatpickr-months,.flatpickr-weekdays {
            display: none;
        }
    </style>
@endsection

@permission('add-families')
    @section('content')
        <div class="col-12">

            @include('management.components.header')
            <div class=" card mt-4  ">
                <div class="card-body">

                    {{ Form::open(['route' => [$resource['route'] . '.store'], 'files' => false, 'class' => 'students_form']) }}
                    <div class="box-body">
                        @include('management.views.' . $resource['view'] . '.form')
                    </div>
                    <button type="submit" class="btn btn-primary mt-4 sbmit_btn"> Submit</button>
                    {!! Form::close() !!}
                </div>
            </div>

        </div>
    @endsection
@endpermission
@section('scripts')
    <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>
    <script src="{{ asset('storage/assets/vendor/libs/tagify/tagify.js') }}"></script>
    <script src="{{ asset('assets/js/forms-tagify.js')}}"></script>


    <script>
        $(function() {
            'use strict';

            $('.students_form').on('submit', function(e) {
                $('.sbmit_btn').html(
                    `<span class="spinner-border text-white me-2 align-self-center loader-sm"></span> Loading ...`
                );
            })
            $('.select2').select2({});

        });
    </script>
  <script>
        document.addEventListener("DOMContentLoaded", function() {
            const monthlySubscriptionForm = document.getElementById('monthly_form');
            const hoursPerCourseForm = document.getElementById('h_per_course_form');
            const hoursSubscriptionForm = document.getElementById('h_sub_form');
            const courseType= "{{old('course_type')}}";

            if (courseType === "0") {
                monthlySubscriptionForm.hidden = false;
                hoursPerCourseForm.hidden = true;
                hoursSubscriptionForm.hidden = true;
            } else if (courseType === "1") {
                hoursPerCourseForm.hidden = false;
                monthlySubscriptionForm.hidden = true;
                hoursSubscriptionForm.hidden = true;
            } else if (courseType === "2") {
                hoursSubscriptionForm.hidden = false;
                monthlySubscriptionForm.hidden = true;
                hoursPerCourseForm.hidden = true;
            }

            // Get radio buttons and corresponding forms
            const radioButtons = document.querySelectorAll('input[name="course_type"]');

            // Add event listener to each radio button
            radioButtons.forEach(function(radioButton) {
                radioButton.addEventListener('change', function() {

                    // Show the form corresponding to the selected radio button
                    if (radioButton.value === '0') {
                        monthlySubscriptionForm.hidden = false;
                        hoursPerCourseForm.hidden = true;
                        hoursSubscriptionForm.hidden = true;
                    } else if (radioButton.value === '1') {
                        hoursPerCourseForm.hidden = false;
                        monthlySubscriptionForm.hidden = true;
                        hoursSubscriptionForm.hidden = true;
                    } else if (radioButton.value === '2') {
                        monthlySubscriptionForm.hidden = true;
                        hoursPerCourseForm.hidden = true;
                        hoursSubscriptionForm.hidden = false;
                    }
                });
            });
        });
    </script>
    <script type="text/javascript">
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
        var yyyy = today.getFullYear();

        // today = mm + '/' + dd + '/' + yyyy;
        today = yyyy + '-' + mm + '-' + dd;
        $(function() {
            $('.basicFlatpickr').flatpickr({
                minDate: new Date(yyyy, mm, 1),
                maxDate: new Date(yyyy, mm, 28),
                // dateFormat: 'd',
                dateFormat: "d",
            });
        });
    </script>
@endsection
