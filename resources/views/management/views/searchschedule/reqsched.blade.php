|@extends('management.layouts.app')

@php
        $counter = 1;
        @endphp

    @section('styles')
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/pickr/pickr-themes.css') }}">
        <link rel="stylesheet" href="{{ asset('storage/assets/vendor/libs/select2/select2.css') }}" />
        @endsection
        
    @permission('search-teacher')
    @section('content')
        {{-- ----------------------------------------- --}}
        <form action="{{ route('management.store_request_schedule') }}" method="POST">
            @csrf
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Request Schedule
                            <p class="text-muted">
                                <small>Send a request for a group of teachers based on a specific time on their timetable
                                </small>
                            </p>
                        </h5>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input class="form-check-input check_btn_click" id="flexCheckDefault0" name="request_type"
                                    checked type="radio" value="2">
                                <label for="flexCheckDefault0" class="mt-1 ms-2"> Requset For Trial Class </label>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-text">
                                <input class="form-check-input check_btn_click" id="flexCheckDefault1" name="request_type"
                                    type="radio" value="1">
                                <label for="flexCheckDefault1" class="mt-1 ms-2"> Requset For Regular Course </label>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name='parent_id' value="{{ request()->segment(3) }}">
                    <input type="hidden" name='student_id' value="{{ request()->segment(4) }}">
                    <div class="card-body">
                        <div class="row trial_section">
                            <div class="col-md-6">
                                <label for="" class="form-label">Select category</label>
                                <select class="select2_course_select select2 form-select form-conntrol"
                                    data-placeholder="Filter Categories" multiple>
                                    <option value="all">All teachers</option>
                                    @foreach ($teachercategory as $cate)
                                        <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bolder">Course Name</label>
                                <select class="form-select" name="course_id">
                                    <option selected disabled>Course Name</option>
                                    @foreach ($courses as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bolder mt-3">Duration (Min)</label>
                                <select name="duration" class="form-select">
                                    <option value="15">15</option>
                                    <option value="30" selected>30</option>
                                    <option value="45">45</option>
                                    <option value="60">60</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bolder mt-3">
                                    Trial Statement
                                    <small> <span class="badge bg-primary mb-1"> (According to the teacher)</span></small>
                                </label>
                                <select name="accounting_statement" class="form-select">
                                    <option value="1">Paid</option>
                                    <option value="2" selected>Paid if continue</option>
                                    <option value="3">Free</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bolder mt-3">
                                    Date
                                    <small><span class="badge bg-primary mb-1">(Student)</span></small></label>
                                <input type="date" name="date" id="basicFlatpickr" placeholder="MM/DD/YYYY"
                                    class="form-control basicFlatpickr">
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bolder mt-3">Time <small><span
                                            class="badge bg-primary mb-1">(Student)</span></small></label>
                                <input type="time" name="time" class="form-control time-picker" placeholder="HH:MM">
                            </div>
                        </div>

                        {{-- ------------------- classes ------------------------- --}}
                        <div class="row course_section" style="display: none">
                            <div class="row col-md-6 ">
                                <div class="col-12">
                                    <label for="" class="form-label d-block">Select category</label>
                                    <select class="select2_course_select select2 form-select form-conntrol"
                                        data-placeholder="Filter Categories" multiple>
                                        <option value="">Select Categories</option>
                                        <option value="all">All teachers</option>

                                        @foreach ($teachercategory as $cate)
                                            <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="fw-bolder mt-3">Course Name</label>
                                    <select class="form-select" name="course_id">
                                        <option selected disabled>Course Name</option>
                                        @foreach ($courses as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="fw-bolder mt-3">Suggested Total Hours</label>
                                    <input type="text" name="total_hours" class="form-control"
                                        id="defaultFormControlInput" aria-describedby="defaultFormControlHelp">
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="fw-bolder mt-3">Date <small><span
                                                class="badge bg-primary mb-1">(Student)</span></small></label>
                                    <input type="date" name="start_date" id="basicFlatpickr" placeholder="MM/DD/YYYY"
                                        class="form-control basicFlatpickr">
                                </div>
                            </div>

                            <div class="row col-md-6">
                                <label class="fw-bolder">TimeTable</label>
                                @for ($i = 0; $i < 7; $i++)
                                    <div class="col-md-12 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <input class="form-check-input" id="schedule{{ $i }}"
                                                    type="checkbox" name="schedule[{{ $i }}][value]"
                                                    value="{{ day_name($i, 'short') }}">
                                                <label for="schedule{{ $i }}" class="mt-1 ms-2">
                                                    {{ day_name($i) }} </label>
                                            </div>
                                            <input type="time" class="form-control time-picker"
                                                name="schedule[{{ $i }}][time]" placeholder="HH:MM">

                                            <select required="" name="schedule[{{ $i }}][duration]"
                                                class="form-control">
                                                <option value="15"> 15 </option>
                                                <option value="30"> 30 </option>
                                                <option value="45"> 45 </option>
                                                <option value="60"> 60 </option>
                                            </select>
                                        </div>
                                    </div>
                                @endfor

                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5> List of Teachers </h5>
                    </div>
                    <div class="card-body">
                        <div class="col-6">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th><input class="form-check-input select_all_btn" id="selectall_input"
                                                    type="checkbox"> <label for="selectall_input">Select All</label></th>
                                            <th>Teacher Name</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0" id="get_teacher_in_categories">
                                        <tr>
                                            <td colspan="3">
                                                <div class="alert alert-info">Select categories to send request</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="my-4 ">
                                <button type="submit" class="btn btn-primary">Send Request</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endsection
    @endpermission

    @section('scripts')
        <script src="{{ asset('storage/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
        <script src="{{ asset('storage/assets/js/extended-ui-sweetalert2.js') }}"></script>


        <script src="{{ asset('storage/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/pickr/pickr.js') }}"></script>

        <script src="{{ asset('assets/js/moment.js') }}"></script>
        <script src="{{ asset('assets/js/homepage.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/libs/select2/select2.js') }}"></script>


        <script>
            $(function() {

                $('.basicFlatpickr').flatpickr({})
                $('.time-picker').flatpickr({
                    enableTime: true,
                    noCalendar: true,
                })
            })
            $(document).ready(function() {
                $('.select2_course_select').select2();
            });
            $('.check_btn_click').on('change', function() {
                $('.trial_section').toggle();
                $('.course_section').toggle();
            });

            $('.select2_course_select').on('change', function(e) {
                'use strict';
                var items = $(this).val();
                $.ajax({
                    url: "{{ route('management.search.search_in_category_teacher') }}",
                    type: 'get',
                    data: {
                        "category": items,
                    },
                    beforeSend: function() {
                        $('#get_teacher_in_categories').html(
                            `<tr><td colspan='3'><div class='text-center'><span class="spinner-border text-white me-2 align-self-center loader-sm"></span></div></td></tr>`
                        );
                    },
                    success: function(data) {
                        if (data.status == '1') {
                            $('#get_teacher_in_categories').html('').append(data.msg);
                        } else {
                            $('#get_teacher_in_categories').html('').append(
                                '<div>Something wrong please try again</div>');
                        }
                    }

                });

            });
            $('.select_all_btn').on('click', function() {
                var isChecked = $(this).prop('checked'); // Get the state of the "Select All" checkbox

                // Set the state of all permission checkboxes
                $('.permision_input').prop('checked', isChecked);
            });
        </script>
    @endsection
